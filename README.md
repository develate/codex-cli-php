# Codex CLI PHP

A small, resilient PHP SDK for controlling Codex through the interfaces shipped
with Codex itself:

- `codex exec --json` for agent turns, JSONL streaming, threads, resume, fork,
  structured output, and images.
- `codex app-server --stdio` for account information, quota windows, credits, and interactive agent turns.
- experimental thread-scoped realtime voice sessions, including WebRTC SDP
  negotiation.

The public model is `Codex → Thread → Turn → Events`. CLI commands and app-server
JSON-RPC are transport details behind that interface.

## Requirements

- PHP 8.2 or newer
- A working, authenticated `codex` executable on `PATH`
- Symfony Process (installed by Composer)

```bash
composer require develate/codex-cli-php
```

## Quick start

```php
use Develate\CodexCli\Codex;
use Develate\CodexCli\Value\Sandbox;

$codex = new Codex();

$thread = $codex->thread(
    cwd: '/var/www/project',
    model: 'gpt-5.6-sol',
    sandbox: Sandbox::WorkspaceWrite,
);

$result = $thread->run('Fix the failing tests.');

echo $result->response;
echo $result->usage->inputTokens;
echo $result->usage->outputTokens;
```

The safe default is `Sandbox::ReadOnly`. Write access must be selected explicitly.
Full access is deliberately conspicuous:

```php
$result = $codex
    ->dangerouslyAllowFullAccess()
    ->in('/isolated/runner')
    ->run('Run the migration.');
```

Use full access only inside a controlled environment.

## Streaming and events

Streaming is the primitive; `run()` consumes the same stream and builds a
`TurnResult`.

```php
use Develate\CodexCli\Event\AgentMessage;
use Develate\CodexCli\Event\CommandExecution;
use Develate\CodexCli\Event\FileChange;

foreach ($thread->stream('Fix the tests.') as $event) {
    if ($event instanceof CommandExecution && $event->phase === 'started') {
        echo '$ '.$event->command.PHP_EOL;
    }

    if ($event instanceof FileChange) {
        echo $event->kind->value.': '.$event->path.PHP_EOL;
    }

    if ($event instanceof AgentMessage) {
        echo $event->text;
    }
}

$result = $thread->result();
```

Known events have typed classes. Unknown top-level events and unknown item types
become `UnknownEvent`; additional fields are never rejected. Every event keeps its
original payload through `$event->raw()`.

## Threads, resume, and fork

After the first successful turn, a thread created with `$codex->thread()`
automatically resumes by ID. The exec transport reapplies the sandbox and
extra writable directories on each turn.

```php
$thread->run('Analyze this project.');
$thread->run('Now fix the problems you found.');

echo $thread->id();
```

An existing thread can be resumed, or a branch can be created lazily. The fork is
performed when the branch receives its first prompt, avoiding an empty Codex turn.

```php
$thread = $codex->resume($threadId);
$branch = $thread->fork();
$branch->run('Try the alternative implementation.');
```

Interactive threads use app-server `thread/fork` to branch the parent's stored
history, then resume the returned child thread on subsequent turns.

For exec, `$codex->resume($id)` leaves the saved workspace and permissions to
Codex. Its effective settings can also depend on local configuration. Pass
`sandbox: Sandbox::ReadOnly` to explicitly request a read-only resume.

An exec fork starts with the PHP thread's working directory, sandbox and
extra writable directories. The SDK places those options before `fork`.
When forking a handle created with `resume()`, the SDK only knows the local
options on that handle. The default fork sandbox is read-only. The SDK does
not look up the original thread's extra writable directories.

## Interactive app-server turns

When the installed CLI supports the app-server turn protocol, register handlers
before creating an interactive thread. Runtime sandbox expansion requests arrive
as a typed `PermissionRequest`; return the subset the user approved. The default
response is scoped to the current turn.

```php
use Develate\CodexCli\Codex;
use Develate\CodexCli\Transport\AppServerTurnTransport;
use Develate\CodexCli\Transport\PermissionRequest;
use Develate\CodexCli\Transport\PermissionResponse;

$codex = new Codex(
    turnTransport: new AppServerTurnTransport,
);

$codex->turnTransport()?->onPermissionRequest(
    function (PermissionRequest $request): PermissionResponse {
        // Present $request->reason and $request->permissions to the user first.
        return PermissionResponse::grant($request->permissions);
    },
);

$thread = $codex->thread(
    cwd: '/project',
    interactive: true,
);
$result = $thread->run('Work in the project and ask before expanding access.');
```

Use `PermissionResponse::deny()` when the user declines. Existing command and
file-change approvals continue to use `onApproval()`, while MCP elicitation
requests use `onElicitation()`.

While an interactive turn is running, `$thread->steer('Focus on the failing tests')`
adds user input to that turn and returns its accepted turn ID. Pass image paths
with `images: [...]`. Steering cannot change the turn's model or permissions,
and an idle thread or an exec transport rejects it with `LogicException`.

For input arriving from a UI or another process, register
`$codex->turnTransport()?->onTick($callback)` before starting the stream. Read
your application's pending input inside the callback and call `steer()` for each
message. The callback runs between reads, including during silent reasoning.
Server rejections are exceptions; catch them in the callback to report delivery
failure while letting the original turn continue. Use `onTick(null)` to remove
the callback.

## Result and usage

```php
echo $result->response;

$result->commands();
$result->fileChanges();
$result->reasoning();
$result->todoList();
$result->errors();

echo $result->usage->totalTokens();
echo $result->usage->uncachedInputTokens();
echo $result->usage->cacheHitRatio();

echo $result->metadata->codexVersion;
echo $result->metadata->requestedModel;
echo $result->metadata->cwd;
```

With Codex 0.178.0 and later, an active goal can trigger several turns in one
exec run. Read the stream to the end. Each `TurnCompleted` carries the usage
reported for that completion. The result sums all five counters across those
completions and takes its response from the last turn. If that turn has no
agent message, the response is empty. Earlier messages remain in `items`.

Each run starts a fresh sum. On resume, the CLI can include earlier usage in
its first completion, so adding results across runs can double-count tokens.
Failed or interrupted turns may omit usage. Account quota is separate.

## Account quota and credits

```php
$quota = $codex->quota();

echo $quota->primary?->usedPercent;
echo $quota->primary?->remainingPercent();
echo $quota->primary?->resetsAt?->format(DATE_ATOM);

echo $quota->secondary?->remainingPercent();
echo $quota->credits?->balance;
```

Quota windows are generic; the SDK does not assume that the primary or secondary
window has a fixed duration. Additional metered buckets are available through
`$quota->additional`, and the complete app-server response remains in `$quota->raw`.

Account metadata is available separately:

```php
$account = $codex->account();

echo $account->type;
echo $account->planType;
```

## Structured output, images, and writable directories

```php
$result = $thread->run(
    prompt: 'Review this code.',
    schema: [
        'type' => 'object',
        'properties' => [
            'approved' => ['type' => 'boolean'],
        ],
        'required' => ['approved'],
        'additionalProperties' => false,
    ],
    images: ['/tmp/reference.png', '/tmp/detail.png'],
);
```

The schema is written to a per-run temporary file and removed after the process
ends. Multiple writable directories can be granted when creating a thread:

```php
$thread = $codex->thread(
    cwd: '/project',
    sandbox: Sandbox::WorkspaceWrite,
    writableDirectories: ['/shared/generated'],
);
```

## Process environment

Every Codex process this SDK starts — `codex exec`, `codex app-server` and the
version probe — inherits the PHP process's environment. Pass `env` to control
that: a string sets a variable for the child, and `false` removes one the parent
would otherwise hand down.

```php
$codex = new Codex(
    binary: '/usr/local/bin/codex',
    env: [
        'CODEX_HOME' => '/var/accounts/alice',
        'OPENAI_API_KEY' => false,
    ],
);
```

Omitting `env` keeps the plain inheriting behaviour. The same parameter exists on
`ExecTransport`, `AppServerTransport` and `AppServerTurnTransport` for callers
that build their own transports.

## Failure model

Malformed JSONL, process startup/timeout/failure, and JSON-RPC errors raise typed
exceptions under `Develate\CodexCli\Exception`. A syntactically valid event with an
unknown type is not an error.

For interactive turns, `TurnResult::errors()` contains `TurnFailed` for failed
or interrupted completion. Its `status` retains the upstream status, including
`interrupted` when an approval is cancelled, and `raw()` retains the complete
app-server notification and structured error details. `exitCode` describes the
transport process; a zero value alone does not establish that the turn succeeded.

## Experimental realtime voice

Realtime uses a persistent app-server connection. Audio chunks are base64-encoded
audio frames, and the app server emits transcript, audio, error, closed, and SDP
notifications as typed `RealtimeNotification` objects. With WebRTC, create the
offer using a real `RTCPeerConnection` and pass its SDP to
`RealtimeTransport::webrtc()`; the remote answer arrives as the
`thread/realtime/sdp` notification.

```php
use Develate\CodexCli\Value\RealtimeStartRequest;
use Develate\CodexCli\Value\RealtimeTransport;

$session = $codex->realtime();
$threadId = $thread->id(); // An existing persisted thread.
try {
    $session->start(new RealtimeStartRequest(
        threadId: $threadId,
        transport: RealtimeTransport::webrtc($offerSdp),
    ));
    $answerSdp = null;
    $deadline = microtime(true) + 30;
    while ($answerSdp === null && microtime(true) < $deadline) {
        foreach ($session->drain() as $notification) {
            if ($notification->method === 'thread/realtime/sdp') {
                $answerSdp = $notification->sdp;
            }
            if (in_array($notification->method, ['thread/realtime/error', 'thread/realtime/closed'], true)) {
                throw new RuntimeException($notification->message ?? $notification->reason ?? 'Realtime closed');
            }
        }
        if ($answerSdp === null) {
            $session->pump(0.1);
        }
    }
    if ($answerSdp === null) {
        throw new RuntimeException('Timed out waiting for SDP');
    }
    // Forward the answer to the browser for setRemoteDescription().
    // Keep this connection open and pump/drain while the call is active.
    $session->stop($threadId); // When the caller ends the call.
} finally {
    $session->close();
}
```

The session opts into `capabilities.experimentalApi` and resumes each thread on
its connection before starting realtime. The installed Codex must support the
requested methods and backend configuration. JSON-RPC errors propagate; there
is no fallback. The PHP SDK does not implement browser media capture, playback,
or a WebRTC peer connection.

For app-server audio streaming, select `RealtimeTransport::websocket()` and call
`$session->appendAudio(new RealtimeAudioChunk($base64Audio, 24000, 1), $threadId)`.
Import `RealtimeAudioChunk` from `Develate\CodexCli\Value` and supply your audio's
actual sample rate and channel count. `appendText($threadId, $text)` sends user
input; its optional third argument is a `RealtimeTextRole` (User, Developer, or
Assistant). `appendSpeech($threadId, $text)` asks the backend to speak.
`RealtimeTransport::existingCall($callId)` attaches to a client-negotiated call
where supported.

Omitting `prompt` retains the server default. Use `prompt: null, omitPrompt: false`
to explicitly disable it, or `prompt: ''` for empty instructions. Optional false
flags are preserved. `version` selects the realtime protocol.

Omit `voice` to use the server's voice preference. Codex 0.174.0 removed
per-session voice selection. The deprecated `voice` argument is forwarded
only when the app-server handshake identifies an older build. Supplying it
on a newer or unrecognized build raises `UnsupportedCodexVersion` before
the session resumes or starts. You can retry without `voice`. The SDK never
changes account voice preferences.

Notifications expose transcript, audio, SDP, version, item ID, error, and closure
fields. Unstable item payloads remain raw JSON in `item`; `params` and `raw` retain
unknown fields and future realtime methods. `onNotification()` listeners run
while requests or `pump()` read messages; call `drain()` regularly to release
queued notifications. `onServerRequest()` allows explicit responses to server
requests during the call; unhandled requests receive an error.

## Development

```bash
composer install
composer test
```

The transport interfaces are dependency-injectable, so unit tests do not need to
start Codex. See the official documentation for
[`codex exec`](https://developers.openai.com/codex/noninteractive) and the
[`codex app-server`](https://developers.openai.com/codex/app-server).

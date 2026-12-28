# Codex CLI release compatibility report — `develate/codex-cli-php`

## Verdict — No update needed

**No further PHP change is required on `main` through [Codex 0.179.0](https://github.com/openai/codex/releases/tag/rust-v0.179.0).**
Commit `8ad9184` handles automatic goal follow-ups introduced in
[0.178.0](https://github.com/openai/codex/releases/tag/rust-v0.178.0).
It sums usage across completed turns and returns only the final turn's response.

**For consumers pinned to v1.9.1**, include `687b1b0` and `8ad9184` in the
next PHP release. That tag still lacks the exec permission, realtime voice
and multi-turn fixes. The local `code-client` path dependency already points
to the fixed revision.

### What changed since the previous report

On December 18 the multi-turn fix existed only in the working tree. It is
now committed and the consumer lockfile moved from `687b1b0` to `8ad9184`
in client commit `92a8e3a`. This resolves the earlier warning about HEAD.
The assessed package files match the December 18 working tree byte for byte.
All 55 stable releases still match their saved publication dates, update
times and release-note hashes. The verdict and upstream checkpoint stand.
Cumulative usage on resume, incomplete usage on failed or interrupted turns
and consumer quota admission remain open.

## Assessment and versions

| Evidence | Result |
| --- | --- |
| Last substantive assessment | **2026-12-22** (Europe/Berlin). |
| Repository | `code-cli/codex-cli-php` on `main`, **`8ad91844e0d3a3151c0ec204913e126af718fbc3`**. Clean working tree before this report edit. |
| PHP package | Latest local tag **v1.9.1** (`f747ab9`), two commits behind HEAD. It differs from v1.9.0 only in this report and lacks the December 12 fixes. No version in [composer.json](../composer.json). The last numbered [changelog](../CHANGELOG.md) entry and consumer path alias are **1.7.0**. Remote publication unverified. |
| Installed CLI | **0.179.0** via PATH `codex --version` and [`Codex::version()`](../src/Codex.php). |
| Latest reviewed public stable | **[0.179.0](https://github.com/openai/codex/releases/tag/rust-v0.179.0)**, published **2026-12-17T22:51:58Z**, [commit def35dc](https://github.com/openai/codex/commit/def35dcf1e9d26e96d542cbe87d9db15d088cb6b). |
| Supported CLI baseline | **Unclear. No supported minimum or range declared.** Review coverage is **0.147.0–0.179.0** (55 releases). Neither endpoint is a support commitment. |

The initial SDK (`1ab829f`) and [current requirements](../README.md#requirements)
ask for a working authenticated executable. `Codex::version()` parses and caches
the version. `supportsInteractiveTurns()` checks the injected transport.
[`UnsupportedCodexVersion`](../src/Exception/UnsupportedCodexVersion.php) now guards explicit realtime voice selection only.
`ThreadTest` and `AppServerTurnTransportTest` supply 0.150.1, 0.157.1,
0.160.0 and 0.179.0 to fakes. `AppServerClient::initialize()` sends client identity 0.1.0.
The consumer's optional `CODEX_MINIMUM_VERSION` has no default for Codex.
None establishes package support. The assessment uses the latest stable
interfaces and treats experimental features separately.

- No applicable `AGENTS.md` in the package or its ancestor paths. Read
  `code-client/AGENTS.md` for the read-only consumer check. Reviewed the local
  tag history, including reset credits (`93c8483`), approvals (`f492150`),
  elicitation (`6fddfcc`), hardening (`e7a0e3d`), realtime (`2925d5c`),
  permissions (`28a0a29`), lifecycle and usage (`4f307c7`), environment and
  collaboration (`8bea1a3`) and fixes in `408bfb6`.
- Assessed package SHA-256 fingerprint over 102 files
  `b4faefe7927d38eaf0ba37072188905173ad2b2bc9c3aa503ae3568747e7c575`.
  The previous commit `687b1b0` had fingerprint
  `b1648eb8a953bdab92ca535a48b1dc14ec43ba57f0a5d5e64131b43adb85fdbe`.
  The v1.9.1 source fingerprint was
  `ef996e790361fce3ac230c4957b3fd9dce2500f52de86f9fc966aaadaf39d48f`.
  Input is all PHP files under `src/` and `tests/` plus `README.md`,
  `CHANGELOG.md`, `composer.json`, `composer.lock` and `phpunit.xml.dist`.
  Sort relative POSIX paths and concatenate each UTF-8 path, NUL, file bytes
  and NUL. Exclude this report.
- `code-client` HEAD `76908046db3e1a4758a159dc94fc9ed8d08b15de` records
  the package revision in [composer.lock](../../../code-client/composer.lock).
  `CodexClientFactory`, `CodexAdapter`, `QuotaService` and `CodexEventNormalizer`
  are unchanged since `207bc00` and have no local edits. No client tests run.
- Reran `php vendor/bin/phpunit --do-not-cache-result --no-coverage` on
  clean HEAD. **155 tests and 749 assertions passed** (PHP 8.6.0, PHPUnit
  11.5.56). Rechecked installed start, resume, fork and app-server help.
  The loopback mock-provider results below are from December 18 on the same
  source and CLI. No authenticated backend, live approvals, billing, redemption
  or media tests.

## Fresh upstream coverage

Checked [GitHub Releases](https://github.com/openai/codex/releases) and API
pages [1](https://api.github.com/repos/openai/codex/releases?per_page=100&page=1),
[2](https://api.github.com/repos/openai/codex/releases?per_page=100&page=2),
[4](https://api.github.com/repos/openai/codex/releases?per_page=100&page=4) and
[5](https://api.github.com/repos/openai/codex/releases?per_page=100&page=5)
through records older than 0.147.0. Recovered an unreadable third page with
overlapping 75-record pages [3](https://api.github.com/repos/openai/codex/releases?per_page=75&page=3),
[4](https://api.github.com/repos/openai/codex/releases?per_page=75&page=4) and
[5](https://api.github.com/repos/openai/codex/releases?per_page=75&page=5)
and individual lookups. Also checked [page 7](https://api.github.com/repos/openai/codex/releases?per_page=75&page=7)
for records older than the review range. Required published, non-draft, non-prerelease records
with an exact three-part numeric CLI tag after stripping optional `rust-v`
or `v`. Excluded suffixed builds and sorted integer triples.

Reconciled 56 numeric tags from [tag pages 1–6](https://api.github.com/repos/openai/codex/tags?per_page=100&page=1)
against release records. The
[0.176.0 record](https://api.github.com/repos/openai/codex/releases/tags/rust-v0.176.0)
again supplied a missing public stable. The [0.177.2 lookup](https://api.github.com/repos/openai/codex/releases/tags/rust-v0.177.2)
still returned 404, so that tag remains excluded. Rechecked the tagged
[exec events](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/exec/src/exec_events.rs),
CLI arguments, goal handling, stdio methods and account, item, thread and
turn types against PHP. The December 18 review also compared the 0.177.4
patch and source trees for 0.177.3, 0.178.0 and 0.179.0.

| Stable release reviewed December 18 | Published (UTC) | Relevant assessment |
| --- | --- | --- |
| [0.177.4](https://github.com/openai/codex/releases/tag/rust-v0.177.4) | 2026-12-12T21:59:07Z | Sparse notes. The [patch](https://github.com/openai/codex/compare/rust-v0.177.3...rust-v0.177.4) stops inheriting the source access program for composer predictions. PHP does not call `thread/sample`. |
| [0.178.0](https://github.com/openai/codex/releases/tag/rust-v0.178.0) | 2026-12-15T22:13:51Z | Active-goal follow-ups change result accounting. More JSONL items, warning severity, saved settings, stdin handling, gateway spending and config validation assessed below. |
| [0.179.0](https://github.com/openai/codex/releases/tag/rust-v0.179.0) | 2026-12-17T22:51:58Z | Separate sandbox retry approvals, read-only symlink protection, optional subagent flags and MCP recovery. Exec still emits per-turn completions. |

## Current findings and actions

### Resolved in `8ad9184` — multi-turn usage and final response

[Goal continuation](https://github.com/openai/codex/pull/66928) follows automatic
turns rooted in the original prompt. [Schema runs and Plan-mode resumes](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/exec/src/lib.rs#L1438-L1444)
skip this behavior. The [event loop](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/exec/src/lib.rs#L1678-L1784)
can wait 30 seconds for the next turn. The [JSONL emitter](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/exec/src/event_processor_with_jsonl_output.rs#L691-L751)
accumulates positive counter deltas, preserving already observed usage across
compaction, and drains that accumulator at each successful completion. This
supersedes the 0.177.3 usage description below.

[OpenAI's integration test](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/exec/tests/suite/completion_backfill_tests.rs#L285-L329)
expects two starts and input counts of 10 and 10. Its [TypeScript SDK](https://github.com/openai/codex/blob/rust-v0.179.0/sdk/typescript/src/thread.ts#L120-L151)
sums all five counters and clears the response at each start.
[`Thread::stream()`](../src/Thread.php) uses one [`TurnResultBuilder`](../src/TurnResultBuilder.php)
for the whole process. At `687b1b0`, `add()` replaced usage on each completion and
`build()` searched messages across all turns. The committed `add()` now accumulates
input, cached input, cache-write input, output and reasoning tokens only from
`TurnCompleted`, leaving app-server snapshots alone. `TurnStarted` resets the
answer while retaining earlier items. The stream still exposes each completion.

| JSONL sequence | Fixed in `8ad9184` | Before fix |
| --- | --- | --- |
| Two successes, “working” then “finished”, 10 input tokens each | “finished”, 20 input tokens | “finished”, 10 input tokens |
| Same sequence with no final message (synthetic edge case) | Empty response, 20 input tokens | “working”, 10 input tokens |

- [ThreadTest](../tests/ThreadTest.php) replays JSONL through the actual
  [parser](../src/Parser/JsonlEventParser.php) and thread API. Regression
  cases cover distinct counters, a silent last turn and a failed follow-up.
  The last case retains completed usage, exposes `TurnFailed` and raises
  `ProcessFailed`. Read through exit even after a completion, since a
  [goal wait timeout](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/exec/src/lib.rs#L1659-L1663)
  can still fail the run.
- **Installed CLI check.** With goals enabled, the mock provider issued goal
  creation and completion calls. Exec emitted two completions of 10 input and
  6 output tokens each. PHP returned “Finished” with 20 input, 4 cached,
  0 cache-write, 12 output and 8 reasoning tokens.
- **Resume caveat.** An automatic resume with a schema kept the thread ID
  and returned the requested JSON. The mock supplied 5 new input tokens.
  The single JSONL completion and PHP result both reported 25, including
  the preceding 20. The [emitter initializes its previous total to zero](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/exec/src/event_processor_with_jsonl_output.rs#L115-L125)
  on process start. PHP starts a new sum for each run and preserves the
  reported values. Avoid adding results across resumes or automatically
  subtracting prior totals without a reliable baseline and reset detection.
  See [result and usage](../README.md#result-and-usage).

### Compatible changes and optional features

- **Exec payloads.** The [item variants](https://github.com/openai/codex/blob/rust-v0.178.0/codex-rs/exec/src/exec_events.rs#L114-L155)
  and emitter match 0.179.0. The replay preserved `tool_call`,
  `function_call_output`, `hook_prompt`, `sub_agent_activity` and
  [warning items](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/exec/src/event_processor_with_jsonl_output.rs#L597-L610)
  as `UnknownEvent` with intact raw payloads. An item of type `error` with
  `severity: warning` did not enter [`TurnResult::errors()`](../src/TurnResult.php).
  Top-level `error` and `turn.failed` remain distinct. A `collab_tool_call`
  with `send_message` remained typed. Richer event classes are optional.
- **Arguments and defaults.** [ExecTransport](../src/Transport/ExecTransport.php)
  still matches the [CLI options](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/exec/src/cli.rs)
  and [input paths](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/exec/src/lib.rs#L1050-L1129)
  for JSON, repeated local images, output schema, ID and prompt. Resume and
  fork append piped input to explicit prompts. [CodexProcess](../src/Process/CodexProcess.php)
  supplies no stdin payload. Check EOF when wrapping the executable. Saved
  model, provider and reasoning effort now survive unless overridden. PHP
  can still specify the model. Eligible new chats may default to GPT-6.3 Astra.
  [Fork](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/exec/src/lib.rs#L1295-L1317)
  and [resume](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/exec/src/lib.rs#L1998-L2025)
  still distinguish launch roots and explicit permissions. Retain the December
  fixes. [Subagent flags](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/exec/src/launch_flags.rs)
  are optional and restricted to fresh local exec.
- **Approvals.** A retry outside the sandbox can reuse `itemId` with its own
  [opaque approvalId](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/app-server-protocol/src/protocol/v2/item.rs#L1708-L1719).
  [AppServerTurnTransport](../src/Transport/AppServerTurnTransport.php)
  calls the handler for each request and forwards this as `ApprovalRequest::callId`
  with the original payload. The consumer's `CodexAdapter::bindApprovals()`
  passes it on. Test accepting the initial request and declining the retry
  on the same item. Never reuse consent based on item ID alone.
- **Stdio and configuration.** [Stdio](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/cli/src/main.rs#L595-L606)
  and the [RPC registry](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/app-server-protocol/src/protocol/common.rs)
  retain the consumed methods. [App-server override validation](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/cli/src/config_override_args.rs#L51-L73)
  now explicitly checks legacy keys on stdio. The daemon exception does
  not apply. [JsonRpcConnection](../src/AppServer/JsonRpcConnection.php) emits
  `-c` only for provided overrides. The [legacy list](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/utils/cli/src/legacy_fields.rs#L229-L237)
  includes common MCP command, environment and approval fields. Validate
  custom nested keys before deployment. No mandatory change for defaults.
- **Interactive turns.** The [thread](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/app-server-protocol/src/protocol/v2/thread.rs)
  and [turn](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/app-server-protocol/src/protocol/v2/turn.rs)
  changes leave start, resume, fork, steering, interruption, local images
  and `outputSchema` usable. Isolated dynamic tools, deferred history images
  and revision tracking are opt-in. The permission and realtime protocol
  files are unchanged since 0.177.3. Interactive extra roots, managed human
  review, presentation metadata, failed-turn usage and missing initial
  snapshots remain limitations as detailed below.
- **Accounts and spending.** [Account read](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/app-server-protocol/src/protocol/v2/account.rs#L646-L667),
  [quota read](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/app-server-protocol/src/protocol/v2/account.rs#L373-L405),
  [sparse notifications and balances](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/app-server-protocol/src/protocol/v2/account.rs#L850-L980)
  and [reset credit parameters and four outcomes](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/app-server-protocol/src/protocol/v2/account.rs#L464-L493)
  still match [AppServerClient](../src/AppServer/AppServerClient.php),
  [QuotaMapper](../src/AppServer/QuotaMapper.php) and the strict
  [AppServerTransport](../src/Transport/AppServerTransport.php) outcome check.
  Account switching is optional. [Gateway spend errors](https://github.com/openai/codex/blob/rust-v0.179.0/codex-rs/app-server-protocol/src/protocol/v2/shared.rs#L71-L87)
  survive in raw structured errors. Rechecked the consumer's sparse merge and
  numeric-window gate. Test explicit `ordinaryUsageAllowed: false` despite
  positive windows and gateway-only limits with either `spendControlReached`
  value. These remain consumer decisions, independent of the exec fix.

**CLI-only upgrades.** Overlapping writable-root and read-only symlink
protections, temporary MCP startup recovery, TUI and platform fixes ship
in Codex. The local executable already includes these releases. Upgrading
the CLI alone cannot fix PHP result aggregation.

## December 12 evidence through 0.177.3

The following findings describe the previous checkpoint. The current review
supersedes its installation, working-tree and exec usage observations.

| Stable release reviewed December 12 | Published (UTC) | Relevant assessment |
| --- | --- | --- |
| [0.171.0](https://github.com/openai/codex/releases/tag/rust-v0.171.0) | 2026-11-20T00:44:47Z | Optional remote exec start/resume. Catalog default moves to GPT-6.2 Sol. Includes permission, steering and late-approval fixes. |
| [0.172.0](https://github.com/openai/codex/releases/tag/rust-v0.172.0) | 2026-11-24T00:03:55Z | Exec resume restores saved permissions, cwd and roots when omitted. Earlier provider errors, more specific spend errors and lazy optional MCP startup. |
| [0.173.0](https://github.com/openai/codex/releases/tag/rust-v0.173.0) | 2026-12-02T02:16:28Z | Shared MCP connections, optional blocking hooks, policy refresh and better transport diagnostics. No new required client method. |
| [0.174.0](https://github.com/openai/codex/releases/tag/rust-v0.174.0) | 2026-12-04T02:05:06Z | Exec respects configured or saved approvals. Repeated read-only resume and sandbox fixes. Removes realtime start voice override. |
| [0.175.0](https://github.com/openai/codex/releases/tag/rust-v0.175.0) | 2026-12-09T01:53:45Z | Optional Cloud exec and provider spend reads. Restricts deprecated `-c`. Fixes local roots, output blocking and resumed token accounting. |
| [0.176.0](https://github.com/openai/codex/releases/tag/rust-v0.176.0) | 2026-12-10T19:52:23Z | Default human reviewer, JSONL message phases, spawn events, distinct search call ID, earlier authentication failure. Verified through the individual release record. |
| [0.176.1](https://github.com/openai/codex/releases/tag/rust-v0.176.1) | 2026-12-11T04:46:14Z | [Patch comparison](https://github.com/openai/codex/compare/rust-v0.176.0...rust-v0.176.1) shows Linux musl build compatibility and version changes only. No exec or RPC source changes. |
| [0.177.0](https://github.com/openai/codex/releases/tag/rust-v0.177.0) | 2026-12-11T00:32:06Z | Steering during compaction, workspace protection on worker resume and longer instruction loading. Verify client-side deadlines separately. |
| [0.177.1](https://github.com/openai/codex/releases/tag/rust-v0.177.1) | 2026-12-11T05:52:49Z | [Patch comparison](https://github.com/openai/codex/compare/rust-v0.177.0...rust-v0.177.1) covers audio context estimation, safety-buffering UI state and musl builds. No exec or RPC schema change. |
| [0.177.3](https://github.com/openai/codex/releases/tag/rust-v0.177.3) | 2026-12-11T23:26:08Z | Bundled default becomes GPT-6.3 Astra. Provider support and option filtering change. Explicit model strings still work subject to provider availability. |

## Retained findings for 0.171.0–0.177.3

### 1. Resolved in `687b1b0` — exec fork and automatic resume permissions

[`Codex`](../src/Codex.php) defaults to read-only. [`Thread::fork()`](../src/Thread.php)
copies the sandbox, cwd and writable directories into the lazy child.
In v1.9.1, [`ExecTransport::command()`](../src/Transport/ExecTransport.php)
built identical fork arguments for read-only, workspace-write and full access.
The local fix passes `--cd`, `--sandbox` and repeated `--add-dir` before
`fork`. Model, images, schema, parent ID and prompt retain their existing
positions relative to the subcommand. See the [updated README](../README.md#threads-resume-and-fork).

- **Resume** can restore saved state or use explicit overrides. See
  [0.172.0](https://github.com/openai/codex/releases/tag/rust-v0.172.0) and
  the [current override filters](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/exec/src/lib.rs#L1883-L1910).
  In the working tree, automatic exec resumes of new or forked threads reapply
  sandbox and writable directories. A plain `Codex::resume($id)` still leaves
  permissions to Codex. Passing an explicit sandbox sets
  [`RunRequest::$overrideResumeSandbox`](../src/Transport/RunRequest.php).
  A fork from an existing ID uses the PHP handle's settings. The SDK cannot
  reconstruct extra roots from history.
- **Fork** sends [launch cwd, workspace roots and sandbox or profile](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/exec/src/lib.rs#L1263-L1285).
  The [selection logic](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/exec/src/lib.rs#L1796-L1879) distinguishes approval
  inheritance from permission inheritance. [App-server restoration](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/app-server/src/request_processors/thread_processor.rs#L5781-L5808)
  depends on whether an override is present. A [trusted project's default
  profile](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/core/src/config/permissions.rs#L72-L107) can allow workspace writes.
  Thus omitting the PHP sandbox can broaden or narrow access and lose extra
  writable roots. This was already possible at [0.170.0](https://github.com/openai/codex/blob/rust-v0.170.0/codex-rs/exec/src/lib.rs#L1182-L1196).
  It is a correction to the previous assessment. No unauthorized write was observed.
- **Validation.** [CLI option handling](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/exec/src/lib.rs#L662-L693)
  feeds these flags into the launch configuration.
  [`ExecTransportTest`](../tests/Transport/ExecTransportTest.php) covers all
  three fork modes, multiple roots, automatic child resume and omitted versus
  explicit sandbox on existing threads. A local 0.177.3 run used a mock
  provider and two opposing launch profiles. Before the resume correction,
  the writable child reverted to read-only and lost its extra root on the
  next turn. Afterward, recorded turn contexts retained read-only under a
  writable profile and workspace-write plus an extra root under a read-only
  profile across start, fork and resume. Parent and child IDs were distinct,
  with the child ID reused on resume. This verified recorded settings, without
  attempting file access or testing full access outside the argument fixture.

**Approvals and trust.** [0.174.0](https://github.com/openai/codex/releases/tag/rust-v0.174.0)
honors configured approvals for new exec threads and ordinarily inherits saved
policy and reviewer on resume/fork. [0.176.0](https://github.com/openai/codex/releases/tag/rust-v0.176.0)
defaults review to the user. [Exec warns on stderr and rejects human requests](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/exec/src/approval_warning.rs).
`CodexProcess` separates stderr from JSONL and `Thread::stream()` surfaces
stderr on nonzero exit. Successful runs can hide warnings from result callers.
Test denial, automatic review where configured, and the separate
[project trust requirement](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/exec/src/lib.rs#L584-L712). Do not grant trust or
relax approvals automatically. Interactive [`threadParams()`](../src/Transport/AppServerTurnTransport.php)
explicitly sends cwd, sandbox and `on-request` (`never` for full access) on
start/resume/fork. It does not forward the extra writable directory list.
Confirm intended roots for interactive use separately.

### 2. Resolved in `687b1b0` — experimental realtime voice

[`RealtimeStartRequest`](../src/Value/RealtimeStartRequest.php) deprecates
`voice` while retaining the legacy serializer. The [README](../README.md#experimental-realtime-voice)
describes the compatibility check.
The field exists in [0.173.0](https://github.com/openai/codex/blob/rust-v0.173.0/codex-rs/app-server-protocol/src/protocol/v2/realtime.rs#L381-L392)
and disappears in [0.174.0](https://github.com/openai/codex/blob/rust-v0.174.0/codex-rs/app-server-protocol/src/protocol/v2/realtime.rs#L317-L388).
[Upstream change #63810](https://github.com/openai/codex/pull/63810) moved voice
selection to ChatGPT account preferences. The [latest request](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/app-server-protocol/src/protocol/v2/realtime.rs#L313-L388)
and [start handler](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/app-server/src/request_processors/turn_processor.rs#L1470-L1563)
cannot apply that per-call override. A successful response need not mean the
voice was selected. `voiceSessionId` is a correlation ID. Default starts omit
`voice`, and transport, model, prompt, version and audio/text controls remain.

[`AppServerClient`](../src/AppServer/AppServerClient.php) reads the server
build from the first product token of [`initialize.userAgent`](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/app-server-protocol/src/protocol/v1.rs).
An explicit voice on 0.174.0 or later or an unrecognized build raises
`UnsupportedCodexVersion` before resume or realtime start. Omit it to retry.
An older recognized build receives the field. The independent realtime
protocol `version` does not participate in this check. A custom user-agent
format may prevent legacy detection. The SDK never converts a session option
into an [account preference write](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/app-server-protocol/src/protocol/common.rs#L1518-L1530).

[`RealtimeTest`](../tests/AppServer/RealtimeTest.php) covers supplied and
omitted voice on 0.173.0, rejection and retry on 0.174.0, 0.177.3 and
unknown builds. The then-installed 0.177.3 stdio server also exercised the
rejection path in an isolated home. No live audio was tested.

### Exec JSONL, structured output, images, errors and usage

- [Arguments](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/exec/src/cli.rs) and [input construction](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/exec/src/lib.rs#L1025-L1112)
  retain `--json`, model, repeated local images, prompt, session ID for resume/fork
  and `--output-schema`. Start still accepts color, cwd, sandbox and additional
  directories. PHP writes and removes a temporary schema and supplies a prompt.
  The restriction on `exec review` does not affect these calls. Remote and Cloud
  modes are optional. The [bundled catalog](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/models-manager/models.json)
  changed defaults again in 0.177.3. Omitted models depend on configuration
  and provider. Explicit model names remain strings.
- The [JSONL schema](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/exec/src/exec_events.rs#L48-L146) adds optional
  `agent_message.phase`. [`JsonlEventParser`](../src/Parser/JsonlEventParser.php)
  keeps it in `raw()['item']['phase']`. PHP `AgentMessage::phase` stays the
  lifecycle, e.g. `completed`. The [emitter](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/exec/src/event_processor_with_jsonl_output.rs#L379-L438)
  recovers missing final messages and emits paired `collab_tool_call` spawn
  events. [`TurnResultBuilder`](../src/TurnResultBuilder.php) selects the last
  completed message. A probe with commentary, spawn start/end, web search,
  final answer and five usage counters returned the answer, child ID and
  expected usage with all raw arrays intact. Add this sequence and a
  partial-answer-only case to [parser fixtures](../tests/Parser/JsonlEventParserTest.php).
- [Web search](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/exec/src/exec_events.rs#L303-L314) now carries `call_id`
  alongside the outer item `id`, fixing [duplicate identifiers](https://github.com/openai/codex/pull/66216).
  This item remains `UnknownEvent`. Raw consumers should distinguish both IDs.
  Unrecognized events and extra metadata require no typed parser changes.
  Command output, patch kinds, reasoning and todo payloads remain readable.
- [Early missing-login failure](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/exec/src/lib.rs#L1144-L1174) can precede
  JSONL for the default OpenAI endpoint. Test `ProcessFailed` with stderr and
  empty stdout separately from malformed JSONL (`InvalidJsonlEvent`), timeout
  and [`turn.failed`](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/exec/src/event_processor_with_jsonl_output.rs#L572-L611).
  Interrupted exec can shut down without a failure event. Interactive failures
  still retain status and structured errors, including the new
  [spend-limit categories](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/app-server-protocol/src/protocol/v2/shared.rs).
- [Exec completion usage](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/exec/src/event_processor_with_jsonl_output.rs#L125-L137)
  copies the latest total or zeros. [`Usage::fromArray()`](../src/Value/Usage.php)
  reads input, cached input, cache-write input, output and reasoning tokens.
  Check resumed totals against a saved baseline before summing multiple runs.
  Interactive [`Turn`](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/app-server-protocol/src/protocol/v2/thread_data.rs#L401-L428)
  still lacks usage. PHP reconstructs successful root deltas from
  [`last` and `total`](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/app-server-protocol/src/protocol/v2/thread.rs#L2275-L2352).
  Missing early snapshots and failed/interrupted turns remain incomplete.
  Preserve root token events and test counters followed by failure. Zero
  aggregate tokens cannot establish zero spending.

### Stdio, interactive turns, accounts, quotas and credits

- [`JsonRpcConnection::connect()`](../src/AppServer/JsonRpcConnection.php)
  uses [`app-server --stdio`](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/cli/src/main.rs#L589-L600).
  [`AppServerClient`](../src/AppServer/AppServerClient.php) still matches
  [initialization](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/app-server-protocol/src/protocol/v1.rs#L29-L57) and the
  [RPC registry](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/app-server-protocol/src/protocol/common.rs). The
  [thread](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/app-server-protocol/src/protocol/v2/thread.rs) and
  [turn](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/app-server-protocol/src/protocol/v2/turn.rs) types accept the
  existing IDs, `excludeTurns`, text, local images, `outputSchema`, steering
  and interruption. Additional history, moderation and [item data](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/app-server-protocol/src/protocol/v2/item.rs)
  survive in raw notifications. Unknown requests still require deliberate
  handling. Existing approval, [permission](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/app-server-protocol/src/protocol/v2/permissions.rs)
  and elicitation fixtures pass. Check steering during compaction and slow
  startup against the interactive transport's 30-second default request timeout.
- **Conditional migration for config overrides.** From [0.175.0](https://github.com/openai/codex/releases/tag/rust-v0.175.0)
  `-c` is deprecated and [validated](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/utils/cli/src/config_override.rs)
  against [legacy keys](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/utils/cli/src/legacy_fields.rs). PHP emits it for
  each `AppServerTurnTransport::$configOverrides` entry. Defaults are empty.
  The consumer's `CodexClientFactory` passes overrides. Its reasoning, model,
  sandbox and approval keys appear in the legacy list. Check nested MCP and
  environment keys in each deployment. Test one accepted key and one unknown
  key, then migrate unsupported settings to dedicated options or configuration.
- [Account read](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/app-server-protocol/src/protocol/v2/account.rs#L629-L650)
  still accepts `refreshToken: false`. [Rate-limit reads](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/app-server-protocol/src/protocol/v2/account.rs#L352-L389)
  can omit params. [Reset-credit consumption](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/app-server-protocol/src/protocol/v2/account.rs#L447-L476)
  keeps `idempotencyKey`, optional `creditId` and the four outcomes `reset`,
  `nothingToReset`, `noCredit`, `alreadyRedeemed` matched by the strict
  [transport](../src/Transport/AppServerTransport.php). Generic windows,
  additional buckets, balances and nullable reset details still map. The
  [sparse merge rule](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/app-server-protocol/src/protocol/v2/account.rs#L830-L858)
  and the `ordinaryUsageAllowed` concern in finding 7 remain.
- **Optional provider-aware quota support.** Since 0.175.0 an optional `threadId`
  selects a loaded thread's provider. PHP opens a separate client for `quota()`
  and reads the default non-project provider. A [configured usage endpoint](https://github.com/openai/codex/blob/rust-v0.177.3/codex-rs/app-server/README.md#L1034-L1065)
  can return `individualLimit` with both windows null and no ChatGPT reset
  credits. [`QuotaMapper`](../src/AppServer/QuotaMapper.php) preserved the raw
  data in synthetic USD cases including unlimited and rounded zero with either
  value of `spendControlReached`. Use that flag for gateway caps. Preserve
  decimal strings, distinguish `usd` from `credit`, and avoid interpreting an
  unlimited placeholder as a percentage. A scoped `usageUnavailable` error
  must not trigger a retry against another account. `JsonRpcException` keeps
  RPC error data. The consumer's `QuotaService::windowsAvailable()` requires at
  least one numeric window, so gateway-only snapshots can fail this check.
  Validate provider identity, sparse updates and explicit ordinary-usage denial
  separately. Typed gateway support is optional for the package.

### CLI-only changes and remaining limits

MCP startup/sharing, plugin hooks, provider routing, model defaults, TUI,
Linux packaging, retry/interruption and platform fixes ship upstream. The
installed launcher already reports the latest reviewed stable. No installation
is needed for this assessment. The compatibility verdict concerns current
package code. Remote publication, every consumer override, live restoration,
billing, backend defaults and experimental capabilities remain unverified.

## Retained findings from earlier stable releases

Findings 3–13 below preserve earlier evidence and open questions. Their tagged
behavior is historical. The current review above supersedes the earlier account
of fork inheritance, exec message phases, voice overrides and installed CLI.
The prior fixes are present in both v1.9 tags and still covered by fixtures.

### 3. Resolved: known interactive item translations and original payloads

The stable app-server
[`CommandExecutionStatus`](https://github.com/openai/codex/blob/rust-v0.160.0/codex-rs/app-server-protocol/src/protocol/v2/item.rs#L1074-L1082)
uses `inProgress`. `NotificationTranslator::item()` now translates it to the
common `in_progress` value, so the parser produces `CommandStatus::InProgress`.
Other known statuses retain their meanings and future statuses remain `Unknown`.
Stable
[`FileUpdateChange` / `PatchChangeKind`](https://github.com/openai/codex/blob/rust-v0.160.0/codex-rs/app-server-protocol/src/protocol/v2/item.rs#L1137-L1154)
uses object kinds such as `{type: "update"}`. `changes()` now reads their `type`,
while retaining older string kinds and path-keyed changes. Regression fixtures
cover add/delete/update with a rename, a future kind, and original diffs.

`NotificationTranslator::translate()` attaches the complete original notification
for every translated event. `JsonlEventParser` passes it to all typed and unknown
events, retaining identity, metadata, diffs, structured errors, and envelope
fields in `raw()`. Exec JSONL parsing explicitly retains its entire original
event, even when a future field is itself named `raw`. The new
`NotificationTranslatorTest` and parser regression exercise these distinctions.
These correct pre-existing defects without rejecting unknown additive fields.

### 4. Resolved: interrupted completion and structured error preservation

`NotificationTranslator::turnCompleted()` now emits `TurnFailed` for an
interrupted completion, including `error: null`, instead of emitting successful
`TurnCompleted`. `TurnFailed::status` preserves the upstream status and defaults
to `failed` for existing exec failures. The interrupted event remains visible in
`TurnResult::errors()`; its original completion/error payload remains in `raw()`.
The README documents that the synthetic app-server process exit 0 describes the
transport and must not be equated with model success.

The stable [turn statuses](https://github.com/openai/codex/blob/rust-v0.160.0/codex-rs/app-server-protocol/src/protocol/v2/turn.rs#L30-L39)
distinguish completed, interrupted, failed, and in-progress. The
[0.159.0 app-server documentation](https://github.com/openai/codex/blob/rust-v0.159.0/codex-rs/app-server/README.md#L1-L8)
adds optional `auto_review.circuit_break_action = "strict"`: interruption includes
`tooManyDenials`; the default leaves the error unset and neither emits a separate
error event. Both cases now retain non-success status and original error details.
New [error variants](https://github.com/openai/codex/blob/rust-v0.160.0/codex-rs/app-server-protocol/src/protocol/v2/shared.rs#L70-L89)
remain additive rather than unsupported protocol versions. JSON-RPC exceptions
continue to retain RPC code/data.

Regression coverage includes failed completion, interruption with and without
structured errors, and `ApprovalDecision::Cancel` followed by interruption. The
stream terminates and avoids a redundant interrupt request. The
[official app-server documentation](https://developers.openai.com/codex/app-server)
corroborates the terminal-status distinction. No authenticated cancellation was
performed.

### 5. Resolved: interactive forks call `thread/fork`

`AppServerTurnTransport::stream()` now dispatches `RunMode::Fork` to the new
`AppServerClient::threadFork()` with the parent thread ID and thread configuration.
That method uses the stable
[`thread/fork` request](https://github.com/openai/codex/blob/rust-v0.160.0/codex-rs/app-server-protocol/src/protocol/v2/thread.rs#L539-L632),
requests metadata without full turn hydration, and validates the returned child
ID. Missing, empty, or reused parent IDs in the response fail visibly instead of
silently using an unrelated or original thread. Missing input parent IDs are
rejected before starting the server.

`AppServerTurnTransportTest` now exercises `Thread::fork()` through the actual
transport/client path: it verifies the parent-ID fork request, returned child ID,
subsequent resume routing, configuration, and absence of `thread/start`. It also
covers invalid child IDs. Upstream performs the history copy; authenticated
history inheritance remains a live-validation limit. Finding 1 covers the separate
exec fork permissions issue.

### 6. Steering and child-thread handling: prior gap resolved/new local behavior assessed

The previous optional `turn/steer` feature is implemented in the **current
committed code** by `Thread::steer()`, `SteerableTransport`,
`AppServerTurnTransport::steer()` / `onTick()`, and `AppServerClient::turnSteer()`.
Its `threadId`, `expectedTurnId`, text/local-image input, and acknowledged
`turnId` match the unchanged
[stable steering schema](https://github.com/openai/codex/blob/rust-v0.160.0/codex-rs/app-server-protocol/src/protocol/v2/turn.rs#L289-L323).
`SteeringTest` covers idle/exec rejection, mismatch/error responses, silent
reasoning, images, and completion buffered before ticking. No claim is made
about a delivered PHP release or live steering latency. The
[0.159.0](https://github.com/openai/codex/releases/tag/rust-v0.159.0)
`instant_interrupt` feature does not require a different wire contract. It was
already default-enabled at the saved 0.162.1 checkpoint; see finding 10 for the
corrected default assessment.

The September 28 `belongsToAnotherThread()` change prevents child lifecycle
and recognized child item notifications from ending or speaking for the root
turn, while keeping collaboration/usage/reroute facts visible. Its dedicated
fake-server test passes. This corrects local root-turn handling; it is not an
upstream protocol break or proof of every multi-agent workflow.

### 7. Earlier fixes and quota watch items retained

- **Interactive usage fix remains present.** Stable `Turn` has no usage field;
  `AppServerTurnTransport::translate()` derives root-turn counters from token
  notification totals and last-response usage, excluding prior turns, repeats,
  out-of-order updates, and child counters. Its test passes. Sources:
  [`Turn`](https://github.com/openai/codex/blob/rust-v0.160.0/codex-rs/app-server-protocol/src/protocol/v2/thread_data.rs#L386-L409)
  and [token notification schema](https://github.com/openai/codex/blob/rust-v0.160.0/codex-rs/app-server-protocol/src/protocol/v2/thread.rs#L1875-L1965).
  Missing initial token updates still prevent complete reconstruction.
- **Sparse quota consumer fix remains present.** The package's typed
  `AccountRateLimitsUpdated` preserves raw sparse notifications; absent sections
  are null. The [upstream merge requirement](https://github.com/openai/codex/blob/rust-v0.160.0/codex-rs/app-server-protocol/src/protocol/v2/account.rs#L650-L660)
  still applies. Current `code-client/app/Agent/QuotaService::persist(partial: true)`
  retains absent sections and the last full-read timestamp. That service remains
  committed in the inspected client HEAD. The package does not guarantee complete
  snapshots from rolling events. This run reconfirmed the merge behavior in the
  current client checkout.
- **`ordinaryUsageAllowed` consumer review remains unresolved.** Introduced in
  [0.154.0](https://github.com/openai/codex/releases/tag/rust-v0.154.0), this
  [nullable backend permission](https://github.com/openai/codex/blob/rust-v0.160.0/codex-rs/app-server-protocol/src/protocol/v2/account.rs#L327-L345)
  is kept only in `Quota::raw`. The inspected client still gates availability
  with positive percentages in `QuotaService::windowsAvailable()`, and its
  normalizer does not expose this signal. Review explicit `false` before
  admitting/retrying a turn; absent/null is not an affirmative permission.
  This is a consumer recommendation, not a new required PHP response-field fix.

### 8. Approvals, sandbox defaults, and optional features

The previous missing-permission-handler finding stays **resolved** by commit
`28a0a29` and the passing `PermissionRequest` / `PermissionResponse` tests. The
[stable permission schema](https://github.com/openai/codex/blob/rust-v0.165.0/codex-rs/app-server-protocol/src/protocol/v2/permissions.rs)
is byte-identical across 0.163.0–0.167.2 (including the intermediate stable tags). Interactive thread setup explicitly uses `on-request`, or `never`
for full access. Command/file approval decisions and MCP elicitation responses
still match the consumed contracts; unknown server requests fail visibly.

[0.158.0](https://github.com/openai/codex/releases/tag/rust-v0.158.0) changes the
terminal-input approval default. Its
[feature default](https://github.com/openai/codex/blob/rust-v0.158.0/codex-rs/features/src/lib.rs)
and [stdin review implementation](https://github.com/openai/codex/blob/rust-v0.158.0/codex-rs/core/src/unified_exec/stdin_approval.rs)
reuse command approval requests with `kind: "writeStdin"` and a distinct
`approvalId`. The package already retains params in `ApprovalRequest::payload`
and that ID in `callId`. Validate repeated callbacks and ensure consumers show
the actual action/reason. More frequent prompts are a behavior/default change,
not a new unhandled RPC method. Sandbox-denial/protected-directory corrections
are CLI behavior; a denied write is not evidence of a PHP serialization break.

The [experimental realtime schema](https://github.com/openai/codex/blob/rust-v0.165.0/codex-rs/app-server-protocol/src/protocol/v2/realtime.rs)
adds optional `voiceSessionId` at 0.164.0; `RealtimeStartRequest` may omit it.
`RealtimeSession`, start/audio/text values and WebRTC/existing-call transports
retained those wire forms at 0.165.0. See finding 2 for the 0.174.0 voice
change. Optional startup/history/handoff/voice-correlation
controls are not required. Backend availability and live media remain unverified.

The async-input watch item remains optional: stable agent-message
[question metadata](https://github.com/openai/codex/blob/rust-v0.157.1/codex-rs/app-server-protocol/src/protocol/v2/item.rs#L251-L263)
already existed at the prior tag and is now preserved in original raw
notifications; typed question presentation remains optional.
The same tagged item schema represents experimental plans as `text`, whereas
`NotificationTranslator::item()` reads `items` and produces an empty todo list.
Plan text is now available in `raw()` as well. Typed plan/question presentation
remains an optional feature gap; no richer typed support is claimed. Add typed
presentation/request handlers only for an
intended workflow. No mandatory new `request_user_input_async` server-request
contract was established. Optional file-ID images, worktrees, item-history
paging, account routing, and model metadata do not require PHP changes merely
because upstream exposes them.

### 9. Retained stable metadata and internal changes: no required fix established

- **Partial-answer messages.** Stable
  [`MessagePhase`](https://github.com/openai/codex/blob/rust-v0.162.1/codex-rs/protocol/src/models.rs#L938-L953)
  adds `partial_answer`; app-server
  [`AgentMessage`](https://github.com/openai/codex/blob/rust-v0.162.1/codex-rs/app-server-protocol/src/protocol/v2/item.rs#L250-L263)
  keeps `text` and optional semantic `phase`. `NotificationTranslator::item()`
  still reads text, and the complete semantic phase survives in `raw()`.
  PHP `AgentMessage::phase` is the item lifecycle (`started`/`completed`), not
  that semantic phase. The 0.162.1 exec emitter omitted semantic phase and
  [selected the latest agent message](https://github.com/openai/codex/blob/rust-v0.162.1/codex-rs/exec/src/event_processor_with_jsonl_output.rs#L387-L403),
  consistent with `TurnResultBuilder::build()`. No new completion or response
  failure is demonstrated. Typed semantic phases and combining/displaying
  partial answers remain optional product decisions. The previously reviewed
  [official app-server documentation](https://learn.chatgpt.com/docs/app-server)
  lists only commentary/final-answer phases; the newer stable-tag enum is the
  evidence for this finding.
- **Turn lineage and sub-agent details.**
  [`TurnStartParams`](https://github.com/openai/codex/blob/rust-v0.162.1/codex-rs/app-server-protocol/src/protocol/v2/turn.rs#L179-L194)
  adds optional `parentTurnId`/`rootTurnId`; direct user work may omit them.
  [`Turn`](https://github.com/openai/codex/blob/rust-v0.162.1/codex-rs/app-server-protocol/src/protocol/v2/thread_data.rs#L386-L404)
  adds nullable `rootTurnId`, while
  [`SubAgentActivity`](https://github.com/openai/codex/blob/rust-v0.162.1/codex-rs/app-server-protocol/src/protocol/v2/item.rs#L393-L411)
  adds model/reasoning metadata. Current requests remain valid. Raw notifications
  retain new fields, and unknown sub-agent items remain observable. Existing
  child-thread filtering and root token-counter handling still apply.
- **Command output and usage.** Core
  [`ExecCommandEndEvent`](https://github.com/openai/codex/blob/rust-v0.162.1/codex-rs/protocol/src/protocol.rs#L3630-L3639)
  removes legacy separate stdout/stderr, retaining aggregate output. Public
  [`CommandExecution`](https://github.com/openai/codex/blob/rust-v0.162.1/codex-rs/app-server-protocol/src/protocol/v2/item.rs#L309-L326)
  still uses `aggregatedOutput`; exec still uses `aggregated_output`.
  `NotificationTranslator` and `JsonlEventParser` already consume those fields.
  Root token-notification fields and the public
  [thread-usage schema](https://github.com/openai/codex/blob/rust-v0.162.1/codex-rs/app-server-protocol/src/protocol/v2/thread_usage.rs)
  are unchanged. New optional
  [backend native-dollar totals](https://github.com/openai/codex/blob/rust-v0.162.1/codex-rs/backend-client/src/client/thread_usage.rs#L13-L37)
  are separate from completion tokens; this package does not call thread-usage
  read RPCs. Their presence does not require changing `Usage` or quota mapping.
- **Errors and unconsumed APIs.**
  [`CodexErrorInfo`](https://github.com/openai/codex/blob/rust-v0.162.1/codex-rs/app-server-protocol/src/protocol/v2/shared.rs#L118-L146)
  gains tolerant upstream decoding of unknown string/object variants; its
  fallback still serializes as `other`. Optional misalignment `reviewTarget`
  remains in original raw errors. The PHP parser does not reject those fields
  or use a closed error enum. The actual `namespaceTools` removal is on
  [`ModelProviderCapabilitiesReadResponse`](https://github.com/openai/codex/blob/rust-v0.162.1/codex-rs/app-server-protocol/src/protocol/v2/model.rs#L43-L49),
  an API this package does not consume. Environment-request/selection changes
  in the [core protocol](https://github.com/openai/codex/blob/rust-v0.162.1/codex-rs/protocol/src/protocol.rs)
  are internal, with consumed thread/turn settings retained. Prediction, goal
  provenance, and environment controls are optional APIs, not new required
  calls. No concrete package call path depends on the removed field.

### 10. Previously reviewed 0.163.0 behavior and optional APIs

- **Steering and interruption defaults.** The release notes highlight instant
  steering and interruption of active Code Mode cells/nested tools. Tagged
  [feature defaults](https://github.com/openai/codex/blob/rust-v0.163.0/codex-rs/features/src/lib.rs#L1195-L1212)
  make Code Mode interruption stable and default-enabled. Correction to the
  prior optional-feature wording: `instant_interrupt` was
  [already default-enabled at 0.162.1](https://github.com/openai/codex/blob/rust-v0.162.1/codex-rs/features/src/lib.rs#L1158-L1163).
  `turn/steer` request/response fields remain unchanged. Existing local
  `Thread::steer()`, terminal-status handling, and buffered-completion tests
  remain relevant; validate late steering rejection and stopping nested tools
  in a live isolated-thread workflow. No new PHP method is required.
- **Daybreak and provider behavior.** The
  [CLI feature gates](https://github.com/openai/codex/blob/rust-v0.163.0/codex-rs/features/src/lib.rs#L1411-L1422)
  now enable CLI Daybreak controls and API-key Cyber program forwarding by
  default. This does not mean every wrapper call selects Daybreak: the
  [configuration preference](https://github.com/openai/codex/blob/rust-v0.163.0/codex-rs/core/src/config/mod.rs#L4406-L4411)
  still defaults to false, and
  [`exec::daybreak::program_for_turn`](https://github.com/openai/codex/blob/rust-v0.163.0/codex-rs/exec/src/daybreak.rs)
  checks provider/account/catalog eligibility, selecting a standard program
  when appropriate or preserving automatic treatment when a catalog entry is
  unavailable. Explicit Daybreak/Cyber selection remains optional PHP API
  support. The wrapper inherits CLI configuration; no newly mandatory argument
  or entitlement claim is established.
- **Cold-resume permissions and runtime fixes.** The
  [thread resume implementation](https://github.com/openai/codex/blob/rust-v0.163.0/codex-rs/app-server/src/request_processors/thread_processor.rs#L4040-L4167)
  restores stored permissions/network grants while respecting explicit
  overrides and managed policy. See finding 1 for exec options. Interactive
  `AppServerTurnTransport::threadParams()` explicitly supplies sandbox and
  approval settings. Check persisted grants without overrides separately from
  explicit overrides. Network-proxy enforcement, standard-shell execution
  replacing patched zsh, and local/remote output-draining fixes ship in the CLI.
  The repeated-diff fix concerns human exec output; the JSONL emitter is
  unchanged. These are runtime changes, not PHP serialization fixes.
- **Incomplete responses and spending.** The
  [terminal error type and retry classification](https://github.com/openai/codex/blob/rust-v0.163.0/codex-rs/protocol/src/error.rs)
  and [sampling error path](https://github.com/openai/codex/blob/rust-v0.163.0/codex-rs/core/src/session/turn.rs#L2768-L2781)
  now stop retrying ordinary incomplete responses and account for any reported
  token usage. They use existing error/token notifications; the public error
  classification falls back to `other`. `NotificationTranslator::turnCompleted()`
  and `TurnFailed` already preserve failure status and original errors.
  **Accounting limit:** `TurnResultBuilder::add()` only installs aggregate
  usage from `TurnCompleted`, and the interactive transport reconstructs usage
  only for successful completion. Failed/interrupted `TurnResult::usage` can
  therefore remain zero even when typed `ThreadTokenUsageUpdated` events
  contain spending. This is a completeness watch item for consumers needing
  failed-turn cost accounting, not a new wire incompatibility. Validate reported
  usage followed by failure/interruption and inspect events rather than treating
  a zero result aggregate as proof of no spending. Upstream's
  [spending-only accounting](https://github.com/openai/codex/blob/rust-v0.163.0/codex-rs/core/src/session/mod.rs#L5059-L5073)
  increments cumulative totals while retaining the stored sampling-context
  `last` value. Per-turn accounting therefore needs total deltas against a known
  root-thread baseline; the final `last` snapshot alone is insufficient.
- **Optional schemas and internal client changes.** The tagged
  [thread schema](https://github.com/openai/codex/blob/rust-v0.163.0/codex-rs/app-server-protocol/src/protocol/v2/thread.rs)
  adds default-false `experimentalPredictionMode`, list exclusions and
  experimental read state; the
  [RPC registry](https://github.com/openai/codex/blob/rust-v0.163.0/codex-rs/app-server-protocol/src/protocol/common.rs)
  adds experimental item lookup/read-state methods and a notification.
  [Tool outputs](https://github.com/openai/codex/blob/rust-v0.163.0/codex-rs/app-server-protocol/src/protocol/v2/turn.rs#L151-L163)
  gain default-false `retain`, and
  [environment setup](https://github.com/openai/codex/blob/rust-v0.163.0/codex-rs/app-server-protocol/src/protocol/v2/environment.rs)
  gains optional `websocketRequestId`. None is required by this package's
  calls. Unknown notifications and extra fields remain observable through raw
  payloads. New realtime v3
  [voices](https://github.com/openai/codex/blob/rust-v0.163.0/codex-rs/protocol/src/protocol.rs#L256-L403)
  fit the then-current voice and version fields. The
  [start/stop RPC implementation](https://github.com/openai/codex/blob/rust-v0.163.0/codex-rs/app-server/src/request_processors/turn_processor.rs#L1212-L1407)
  retains the package's consumed operations despite new core attachment/session
  behavior. MCP
  [elicitation abandonment](https://github.com/openai/codex/blob/rust-v0.163.0/codex-rs/protocol/src/approvals.rs#L451-L456)
  is an internal event, and Rust
  [connection-bound reply handles](https://github.com/openai/codex/blob/rust-v0.163.0/codex-rs/app-server-client/src/server_request.rs)
  are client internals. Neither establishes a new mandatory JSON-RPC request
  that the PHP connection must answer.

### 11. Retained 0.164.0–0.165.0 changes and focused impact

- **Resume/fork persistence and overrides.**
  [0.164.0](https://github.com/openai/codex/releases/tag/rust-v0.164.0) fixes lookup
  of compressed histories and restores saved model/provider/reasoning settings.
  The [previously reviewed thread processor](https://github.com/openai/codex/blob/rust-v0.165.0/codex-rs/app-server/src/request_processors/thread_processor.rs)
  preserves explicit overrides and restores saved settings when absent. PHP
  `threadParams()` still explicitly sends sandbox/approval settings and any
  selected model. Finding 1 describes the revised exec arguments.
  The new [fork fields](https://github.com/openai/codex/blob/rust-v0.165.0/codex-rs/app-server-protocol/src/protocol/v2/thread.rs)
  `attachToSource` and `experimentalDisablePredictionMcp` both default false.
  Omitted/false attachment explicitly creates an ordinary fork; prediction MCP
  controls apply only to prediction mode. Existing `AppServerClient::threadFork()`
  stays valid. Attached forks, experimental samples/cancellation, prompt-cache
  controls and metadata patches are optional feature support. Validate saved
  history/settings with omitted versus explicit model/sandbox overrides.
- **Image-generation references.** The
  [image extension item](https://github.com/openai/codex/blob/rust-v0.164.0/codex-rs/ext/items/src/image_generation.rs)
  adds `GeneratedImageRef`, flattened/untagged into **either `fileId` or legacy
  `result`**, plus optional `inputImages` path/hash metadata. The Rust `image`
  member is not a nested wire field. A raw caller that assumes `result` is always
  present must handle file IDs. `NotificationTranslator` does not type
  `imageGeneration`; it returns `UnknownEvent` and preserves the full original
  item. Both alternatives passed the November 12 read-only PHP preservation probes. This is an
  optional image-consumer/reference feature gap, not a required wrapper parser
  change. Local input images, structured-output schema requests and exec JSONL
  remain unchanged. Web-search/sleep extension-item blobs are also unchanged.
- **Terminal model-not-found errors.**
  [0.165.0](https://github.com/openai/codex/releases/tag/rust-v0.165.0) stops retrying
  provider model-not-found failures and preserves the provider message. The
  [error definition](https://github.com/openai/codex/blob/rust-v0.165.0/codex-rs/protocol/src/error.rs)
  and [public error classification](https://github.com/openai/codex/blob/rust-v0.165.0/codex-rs/app-server-protocol/src/protocol/v2/shared.rs)
  add `modelNotFound`; existing failure events/statuses remain. `TurnFailed`,
  `ErrorEvent` and JSON-RPC exceptions retain their error/raw data and do not use
  a closed PHP error enum. The November 12 failure probe passed. Consumers may classify
  this terminal error explicitly to avoid their own pointless retries; no new
  required PHP wire field or argument is established.
- **Usage and compaction.** The
  [0.164.0 token-usage correction](https://github.com/openai/codex/pull/55991/files)
  avoids counting retained reasoning twice for Responses Lite context estimates
  ([tagged accounting code](https://github.com/openai/codex/blob/rust-v0.165.0/codex-rs/core/src/session/mod.rs#L5227-L5330)).
  It does not remove or rename public completion counters or token notifications;
  the [public thread-usage schema](https://github.com/openai/codex/blob/rust-v0.165.0/codex-rs/app-server-protocol/src/protocol/v2/thread_usage.rs)
  remains identical across the three compared tags. `Usage` and root-thread
  reconstruction remain applicable. Compaction fallback fixes ship in the CLI.
  The failed/interrupted aggregate limit in finding 10 persists; corrected CLI
  estimates do not resolve it. Validate repeated/out-of-order root counters,
  child exclusion and reported usage followed by failure/interruption.
- **Provider and default behavior.**
  [0.165.0](https://github.com/openai/codex/releases/tag/rust-v0.165.0) adds Vertex AI
  (`model_provider="gcp"`) and Terra catalog entries. The wrapper passes model
  strings and inherits provider configuration; configuring a new provider or
  adding typed account details is optional. The
  [feature defaults](https://github.com/openai/codex/blob/rust-v0.165.0/codex-rs/features/src/lib.rs)
  enable reasoning-effort overrides for supported models. PHP has no typed effort
  argument to update. Fresh-profile memory v2 selection in
  [configuration loading](https://github.com/openai/codex/blob/rust-v0.165.0/codex-rs/core/src/config/mod.rs)
  is conditional on memory enablement, no explicit version, no dual-write opt-out,
  and demonstrably absent v1 storage. It preserves explicit choices. These
  behavior changes do not make new request fields mandatory. Incremental tools
  and coordinated MCP OAuth refresh are also default-enabled relative to
  0.163.0. Worktree and TUI voice compatibility gates are retired while their
  functionality remains available. The wrapper does not depend on those gates;
  these defaults introduce no new required JSON-RPC fields or callbacks.
- **Approvals, MCP and CLI-only fixes.** Existing command/file/permission and
  elicitation request schemas are unchanged. [0.164.0](https://github.com/openai/codex/releases/tag/rust-v0.164.0)
  improves enterprise MCP auth, credential masking, sandbox path/symlink checks,
  Windows proxy auth, config-override forwarding and permission-selection races.
  [0.165.0](https://github.com/openai/codex/releases/tag/rust-v0.165.0) fixes dropped
  remote MCP request cancellation and prevents queued agent messages waking work
  after interruption/Plan mode. These use existing protocols; extra review
  notifications remain observable as raw events. Fresh-TUI approval-reviewer
  defaults concern the TUI and do not replace PHP's explicit interactive
  `approvalPolicy`. Marketplace URL validation, installation/log cleanup and UI
  changes also ship in the CLI. Validate interrupt/cancel behavior in an isolated
  authenticated workflow if those features are used; no such run was performed.

### 12. Retained 0.166.0–0.167.2 changes and focused impact

- **Flat item timestamps and image metadata.** The
  [0.166.0 item schema](https://github.com/openai/codex/blob/rust-v0.166.0/codex-rs/app-server-protocol/src/protocol/v2/item.rs)
  wraps Rust `ThreadItemPayload` with `#[serde(flatten)]` and optional
  `startedAtMs`/`completedAtMs`. The JSON item still has top-level `type`, `id`,
  text/status/output and other payload fields. `NotificationTranslator::item()`
  reads the same fields and the parser keeps the original notification. No PHP
  `payload` unwrapping is required. The
  [image-generation extension](https://github.com/openai/codex/blob/rust-v0.167.2/codex-rs/ext/items/src/image_generation.rs)
  now serializes optional `generationId`; existing `fileId`/`result` alternatives
  and failure details remain raw. November 12 PHP probes passed for timestamps and
  both image alternatives. Typed duration/image/correlation support is optional.
- **Resume/fork settings and reasoning accounting.**
  [0.166.0](https://github.com/openai/codex/releases/tag/rust-v0.166.0) fixes
  acknowledged approval/permission restoration and persisted reasoning accounting.
  [Persisted settings](https://github.com/openai/codex/blob/rust-v0.167.2/codex-rs/app-server/src/request_processors/persisted_resume_settings.rs)
  prefer owner-known applied settings over stale turn context; the
  [thread processor](https://github.com/openai/codex/blob/rust-v0.167.2/codex-rs/app-server/src/request_processors/thread_processor.rs)
  preserves explicit sandbox/profile and approval overrides. PHP interactive
  `threadParams()` supplies explicit sandbox and approval settings. See finding 1
  for the exec changes.
  [Reasoning-accounting changes](https://github.com/openai/codex/pull/57839/files)
  persist whether last usage already includes reasoning, avoiding recounting it
  on resume/fork. Public consumed token counters are not renamed. The
  [exec completion backfill](https://github.com/openai/codex/blob/rust-v0.167.2/codex-rs/exec/src/lib.rs#L1749)
  also recovers terminal items via paginated history under backpressure, inside
  the CLI; PHP needs no new history RPC. Test saved settings versus explicit
  overrides, compaction after resumed history and final output under backpressure.
- **Managed commands requiring a person.**
  [0.167.0](https://github.com/openai/codex/releases/tag/rust-v0.167.0) introduces
  managed `requirements.toml` command rules with `decision = "prompt-user"`.
  The [tagged app-server documentation](https://github.com/openai/codex/blob/rust-v0.167.2/codex-rs/app-server/README.md)
  requires both `experimentalApi: true` and `requiredHumanApproval: true` before
  a client can receive `humanCommand` approvals. Without a capable connection,
  the command is rejected. The
  [capability schema](https://github.com/openai/codex/blob/rust-v0.167.2/codex-rs/app-server-protocol/src/protocol/v1.rs)
  defaults the new flag to false; the
  [exec client](https://github.com/openai/codex/blob/rust-v0.167.2/codex-rs/exec/src/lib.rs)
  also sets it false. PHP `AppServerClient::initialize()` does not advertise it,
  so this managed workflow is **not supported by the current wrapper**. Ordinary
  approval and permission contracts remain usable. Supporting these checkpoints
  is optional unless deployment policy requires them; it needs a real human
  presentation path and one-time accept/decline/cancel decisions. Advertising the
  capability for an automated callback would not fulfill that contract. Validate
  unsupported rejection and a reviewed human decision if adding support.
- **Accounts, notifications and input additions.** Nullable `workspaceName` and
  experimental account-session/GCP setup APIs do not affect current account
  reads. New `thread/section/changed` notifications are raw `UnknownEvent`.
  The [turn schema](https://github.com/openai/codex/blob/rust-v0.167.2/codex-rs/app-server-protocol/src/protocol/v2/turn.rs)
  adds optional names to additional context and a file-ID audio alternative.
  Uploaded audio file input is explicitly
  [rejected at runtime in this build](https://github.com/openai/codex/blob/rust-v0.167.2/codex-rs/core/src/session/turn.rs#L1048);
  schema acceptance does not establish usable audio input. PHP sends neither
  additional-context nor audio inputs. Local-image/text input, output schemas
  and steering keep their consumed forms. Richer typed APIs are optional and
  should be validated for an intended workflow.
- **Errors and usage metadata.** The
  [error schema](https://github.com/openai/codex/blob/rust-v0.167.2/codex-rs/app-server-protocol/src/protocol/v2/shared.rs)
  adds `policyCapacityUnavailable`. `TurnFailed` and `ErrorEvent` retain errors
  and raw data; the PHP code has no closed error enum to update. A focused November 12
  failure probe passed. The
  [thread-usage schema](https://github.com/openai/codex/blob/rust-v0.166.0/codex-rs/app-server-protocol/src/protocol/v2/thread_usage.rs)
  adds optional `nativeUsageUsdMicros`, distinct from credit estimates and token
  counts; missing/null means unknown, not zero. This package does not call that
  usage-read RPC. Typed billing support is optional. The 0.167.0 compaction fix
  includes retained output after failed/missing-usage responses; it does not fix
  PHP's failed/interrupted result-aggregate limitation (finding 10).
- **Provider tool defaults and CLI runtime upgrades.** Sparse
  [0.167.1 notes](https://github.com/openai/codex/releases/tag/rust-v0.167.1) were
  supplemented with the [tag comparison](https://github.com/openai/codex/compare/rust-v0.167.0...rust-v0.167.1):
  11 changed files, including core tool world state, turn/compaction handling,
  retained top-level hosted web-search configuration and the default-disabled
  `incremental_tools_legacy` Bedrock flag. The next
  [tag comparison](https://github.com/openai/codex/compare/rust-v0.167.1...rust-v0.167.2)
  changes seven files. Its
  [feature defaults](https://github.com/openai/codex/blob/rust-v0.167.2/codex-rs/features/src/lib.rs)
  enable the separate `incremental_tools_legacy_gcp` flag; setting it false opts
  out, while Bedrock's separate flag stays false. These affect provider request
  construction, not the wrapper's event/argument contract. Consumed CLI/protocol
  blobs are identical at 0.167.0/0.167.1/0.167.2. Network prompt lifecycle,
  realtime-history retention, app-server startup/shutdown, MCP sharing and
  authentication, model catalogs, standalone packaging and TUI fixes ship in
  the CLI. No PHP install/upgrade was performed.

### 13. Retained 0.168.0–0.170.0 changes and focused impact

- **Project trust now stays explicit in exec.**
  [0.169.0](https://github.com/openai/codex/releases/tag/rust-v0.169.0) corrects
  implicit project trust under `--sandbox workspace-write`. Untrusted project
  configuration and MCP servers stay disabled; the command can run with those
  layers omitted and warning on stderr. The
  [0.170.0 exec implementation](https://github.com/openai/codex/blob/rust-v0.170.0/codex-rs/exec/src/lib.rs#L551)
  only persists trust when the caller explicitly requests `--trust` and no saved
  decision exists; an explicitly untrusted project is refused. The embedded
  exec app-server uses a default cwd rather than granting trust through explicit
  thread startup cwd. PHP's existing arguments remain valid, but deployments
  relying on local config/MCP need a deliberately trusted project. Exposing an
  explicit trust choice is optional; automatically appending `--trust` would
  change authority. Interactive PHP still supplies explicit `cwd` under its
  existing thread-start contract; do not assume its trust path is identical to
  exec. Validate pretrusted/untrusted directories, warnings, MCP discovery and
  start/resume/fork using isolated configuration; no real trust was changed.
- **Message display metadata is preserved, not interpreted.** The
  [item schema](https://github.com/openai/codex/blob/rust-v0.170.0/codex-rs/app-server-protocol/src/protocol/v2/item.rs)
  adds optional agent-message `moderation` with `moderated` and `display`.
  The [version-1 display contract](https://github.com/openai/codex/blob/rust-v0.170.0/codex-rs/protocol/src/items/display.rs)
  describes recovered Chat-answer presentation with `mode: show/hide/block`,
  annotations, replacement/reason and trusted-contact hints. Unreadable stored
  display keeps the upstream moderation flag restrictive. `NotificationTranslator`
  and `JsonlEventParser` preserve the whole original notification; typed
  `AgentMessage::text` and `TurnResultBuilder` do **not** apply those presentation
  instructions. This is an optional presentation-support gap for consumers
  implementing such replay UIs, not a rejected wire payload. Validate raw
  version-1 show/hide/block, absent display and unknown versions before adding
  presentation support; retaining text alone does not implement that contract.
- **Content telemetry is separate from turn usage.**
  [Item completion](https://github.com/openai/codex/blob/rust-v0.170.0/codex-rs/app-server-protocol/src/protocol/v2/item.rs)
  adds nullable `contentTokenCount` for native assistant-content tokens, including
  a sampled footer. It is completion telemetry, not stored item data or a
  replacement for `Usage` counters. PHP preserves it raw. Root token-notification
  and successful-turn reconstruction fields remain; failed/interrupted aggregate
  accounting still has the limitation in finding 10. Read-only probes confirm
  display/content fields and `inferenceHookDenied` errors survive translation.
- **History, account and environment APIs remain optional.** The
  [thread schema](https://github.com/openai/codex/blob/rust-v0.170.0/codex-rs/app-server-protocol/src/protocol/v2/thread.rs)
  adds account-scoped history filtering, attached-thread search, queued-input
  metadata, prepared-plan handoff and experimental deferred command/MCP history
  outputs. Deferral requires opt-in; this PHP package calls none of these APIs.
  Existing start/resume/fork and text/local-image turn inputs remain valid.
  Thread/turn settings may update environments; these are optional APIs, not
  required changes to PHP's child-process `env`. Optional account `userId`,
  gateway/device-sign-in and security notices stay raw or uncalled.
- **Sandbox, approvals and terminal errors remain usable.**
  [0.170.0](https://github.com/openai/codex/releases/tag/rust-v0.170.0) fixes
  permission updates and child threads losing prior restrictions; legacy
  sandbox/profile conversions and resume overrides are handled in the CLI.
  The consumed [permission schema](https://github.com/openai/codex/blob/rust-v0.170.0/codex-rs/app-server-protocol/src/protocol/v2/permissions.rs)
  and [initialization capabilities](https://github.com/openai/codex/blob/rust-v0.170.0/codex-rs/app-server-protocol/src/protocol/v1.rs)
  match 0.167.2. Ordinary command/file/MCP approval callbacks remain applicable;
  managed human-command restrictions remain unresolved optional support.
  The [error schema](https://github.com/openai/codex/blob/rust-v0.170.0/codex-rs/app-server-protocol/src/protocol/v2/shared.rs)
  adds `inferenceHookDenied`; CLI terminal classification also avoids retrying
  explicit authentication/workspace/access-program/content-policy denials.
  PHP retains message/status/structured raw errors without a closed error enum.
  Validate persisted restrictions across resume/fork, denied actions, terminal
  failure and cancellation followed by a new turn; upstream runtime fixes do
  not resolve PHP's failed-turn aggregate-usage gap.
- **Audio/image and realtime features are optional.**
  [0.168.0](https://github.com/openai/codex/releases/tag/rust-v0.168.0) enables
  uploaded recordings for audio-capable models with rejected-recording recovery
  and duration budgeting. This supersedes the runtime rejection noted for the
  older 0.167.2 build in finding 12; PHP still sends text/local-image inputs.
  GIF generation remains feature-gated and default-disabled in the
  [0.170.0 feature source](https://github.com/openai/codex/blob/rust-v0.170.0/codex-rs/features/src/lib.rs).
  Generated image/animation payloads remain raw. The
  [realtime RPC schema](https://github.com/openai/codex/blob/rust-v0.170.0/codex-rs/app-server-protocol/src/protocol/v2/realtime.rs)
  is unchanged from 0.167.2; TUI WebRTC negotiation does not require new PHP
  fields. Neither media backend availability nor a live session was tested.
- **Sparse patch notes and provider defaults were checked by tag.**
  [0.169.1 notes](https://github.com/openai/codex/releases/tag/rust-v0.169.1)
  have no verified highlights. Its
  [comparison](https://github.com/openai/codex/compare/rust-v0.169.0...rust-v0.169.1)
  is divergent (four added commits, one behind; 42 changed files), but every
  exec/app-server protocol file matches 0.169.0. Tagged changes default-enable
  Bedrock legacy incremental tools, normalize its completed commentary and add
  GPT-6.2 Sol/Astra catalogs. The
  [0.170.0 features](https://github.com/openai/codex/blob/rust-v0.170.0/codex-rs/features/src/lib.rs)
  and [catalog](https://github.com/openai/codex/blob/rust-v0.170.0/codex-rs/models-manager/models.json)
  retain those defaults/catalog entries. Other new defaults include retained
  client-tool outputs, unified image budgeting, untrusted context as tool output
  and Code Mode gRPC/output truncation. PHP accepts model strings and inherits
  CLI defaults; no new argument or token-counter shape is required.
- **CLI-only runtime upgrades.** Steering during final transcript flush, saved
  provider restoration, interruption/late-abort isolation, oversized WebSocket
  HTTP fallback, MCP OAuth races, Cloud reconnection and Windows runtime fixes
  ship upstream. New same-name MCP/environment support is experimental.
  These changes may improve execution but do not by themselves require a PHP
  release.

## Other unresolved questions

- Document a supported minimum per transport after integration validation.
  Align the numbered changelog and consumer path alias when appropriate.
  Local tags alone do not verify distribution.
- Historical 0.157.1 highlights remain incomplete. The retained
  [tag comparison](https://github.com/openai/codex/compare/rust-v0.157.0...rust-v0.157.1)
  and source observations still apply. The 0.167.1, 0.169.1, 0.176.1 and
  0.177.1 summaries rely on source comparisons for sparse notes.
- Test managed human approvals only with an appropriate human interface.
  Moderation display, plan/question presentation, billing, image references,
  worktree and history controls remain optional. Raw storage alone does not
  implement a display policy or provide typed feature support.

## Earlier release summaries

| Stable release retained from November 19 | Published (UTC) | Relevant assessment |
| --- | --- | --- |
| [0.168.0](https://github.com/openai/codex/releases/tag/rust-v0.168.0) | 2026-11-13T03:54:29Z | Steering/provider restoration fixes, completion content-token telemetry, optional audio and animated-image features, account-scoped history discovery. Existing consumed inputs/events remain valid. |
| [0.169.0](https://github.com/openai/codex/releases/tag/rust-v0.169.0) | 2026-11-13T08:37:05Z | Explicit project trust for exec config/MCP, raw moderation/display and account metadata, optional gateway/settings/history APIs, terminal-error and interruption fixes. |
| [0.169.1](https://github.com/openai/codex/releases/tag/rust-v0.169.1) | 2026-11-17T22:21:10Z | Sparse notes supplemented with tagged source: Bedrock incremental-tool defaults/commentary normalization and model catalogs. All exec/app-server protocol files match 0.169.0. |
| [0.170.0](https://github.com/openai/codex/releases/tag/rust-v0.170.0) | 2026-11-18T03:40:48Z | Sandbox/child restrictions, WebSocket fallback, OAuth and Cloud reconnect fixes; optional environment/MCP and TUI realtime features. No new mandatory PHP request fields. |

Stable releases retained from the November 12 review:

| Previously reviewed stable release | Published (UTC) | Relevant assessment |
| --- | --- | --- |
| [0.166.0](https://github.com/openai/codex/releases/tag/rust-v0.166.0) | 2026-10-29T19:47:53Z | Preserves acknowledged permissions and reasoning accounting on resume/fork; fixes thread startup/shutdown. Adds flat item timestamps, optional native-dollar usage and metadata. No consumed command/payload removal. |
| [0.167.0](https://github.com/openai/codex/releases/tag/rust-v0.167.0) | 2026-11-06T01:40:00Z | Managed fresh-human checkpoints require an explicit client capability; unsupported clients reject those commands. Network prompt lifecycle, failed/missing-usage compaction and realtime history fixes ship in the CLI. Optional notification/input/error additions remain tolerated. |
| [0.167.1](https://github.com/openai/codex/releases/tag/rust-v0.167.1) | 2026-11-10T21:32:01Z | Notes contain only a changelog link. Tagged changes add default-disabled legacy Bedrock incremental tools and related core request/world-state handling. Consumed CLI/protocol schemas are unchanged from 0.167.0. |
| [0.167.2](https://github.com/openai/codex/releases/tag/rust-v0.167.2) | 2026-11-11T22:44:46Z | Default-enables legacy GCP incremental tool updates; Bedrock's separate flag stays default-disabled. Internal provider request/compaction behavior changes, with consumed exec/app-server contracts unchanged. |

Stable releases retained from the October 27 review:

| Stable release | Published (UTC) | Relevant assessment |
| --- | --- | --- |
| [0.164.0](https://github.com/openai/codex/releases/tag/rust-v0.164.0) | 2026-10-23T04:48:10Z | Saved session settings/compressed-history restoration, config/compaction/MCP/sandbox fixes, file-ID image results and optional APIs. |
| [0.165.0](https://github.com/openai/codex/releases/tag/rust-v0.165.0) | 2026-10-27T20:09:38Z | Vertex AI account/provider, attached forks, conditional defaults, terminal model-not-found errors and MCP cancellation fixes. Previous checkpoint; retained findings remain below. |

Stable release retained from the October 19 review:

| Stable release | Published (UTC) | Relevant assessment |
| --- | --- | --- |
| [0.163.0](https://github.com/openai/codex/releases/tag/rust-v0.163.0) | 2026-10-15T21:30:38Z | Default-enabled CLI Daybreak controls/API-key program forwarding, Code Mode interruption, cold-resume permission restoration, incomplete-response error/usage accounting, and runtime fixes. Previous checkpoint; failed-turn usage and optional API findings remain below. |

Stable releases retained from the October 11 review:

| Stable release | Published (UTC) | Relevant assessment |
| --- | --- | --- |
| [0.160.1](https://github.com/openai/codex/releases/tag/rust-v0.160.1) | 2026-10-05T18:29:37Z | Windows remote stdio MCP environment fix; CLI runtime change. No consumed argument or payload change. |
| [0.161.0](https://github.com/openai/codex/releases/tag/rust-v0.161.0) | 2026-10-07T15:58:45Z | Catalog/default-model, permissions, resume/history, retry, Bedrock, voice, and MCP improvements. Optional experimental `--cyber-access-program` does not affect commands that omit it. Daybreak controls/routing require opt-in. |
| [0.162.0](https://github.com/openai/codex/releases/tag/rust-v0.162.0) | 2026-10-08T18:55:59Z | Worktree/TUI/provider/Code Mode features plus sandbox, CRLF, retry, and Windows fixes. Command-output consolidation retains consumed aggregate fields; partial-answer phase, turn lineage, and usage changes are assessed below. |
| [0.162.1](https://github.com/openai/codex/releases/tag/rust-v0.162.1) | 2026-10-09T19:44:51Z | Multiline asynchronous-question TUI rendering and background-server feature-compatibility startup fixes; CLI runtime improvements. No consumed wire-contract removal found. |

The earlier stable-release observations remain relevant historical context:

| Stable release retained from the October 3 review | Published (UTC) | Relevant assessment |
| --- | --- | --- |
| [0.158.0](https://github.com/openai/codex/releases/tag/rust-v0.158.0) | 2026-09-28T05:07:23Z | Terminal-input approval becomes a default for elevated commands; command completion now retains early output and launch failures. Image-generation background/file-backed-image improvements, sandbox fixes, and optional executor WebSocket authentication do not require new PHP wire fields. |
| [0.159.0](https://github.com/openai/codex/releases/tag/rust-v0.159.0) | 2026-09-29T08:05:42Z | Optional `instant_interrupt`, steering continuation fixes, item-history anchors, sandbox denial preservation, and default `.aws` protections. Tagged code also adds opt-in structured circuit-breaker errors; see interruption handling below. |
| [0.159.1](https://github.com/openai/codex/releases/tag/rust-v0.159.1) | 2026-09-29T20:32:34Z | Bundled default model changes to GPT-6.1 Sol. The package accepts model strings and can explicitly select one; no PHP API change is required. |
| [0.159.2](https://github.com/openai/codex/releases/tag/rust-v0.159.2) | 2026-09-29T23:57:16Z | Windows console-suppression fix; CLI-only upgrade. |
| [0.159.3](https://github.com/openai/codex/releases/tag/rust-v0.159.3) | 2026-09-30T22:57:34Z | Optional local account-security reminders; CLI UI behavior. |
| [0.160.0](https://github.com/openai/codex/releases/tag/rust-v0.160.0) | 2026-10-01T20:19:13Z | Provider defaults/catalogs, TUI resume/fork, projectless sessions, queued-input reconnection, environment preparation, SQLite, and Windows fixes. Prior interface checkpoint; the PHP fixes are retained below. |

## Checkpoint for subsequent runs

Use this file as the persistent review state. Fetch releases fresh and paginate
to cover this inventory; filter stability flags and numeric versions before
comparison. Reconcile numeric tags with individual release lookups, especially
when a previously verified record is missing from pagination. Compare new
stable releases, the exact note-body hashes below,
publication/stability metadata, and relevant package source/history/working-tree
changes. Reassess every unresolved finding even when no newer stable exists.
An input-fingerprint or repository revision change triggers inspection, not an
automatic report rewrite.

Update this report only for substantive new reviewed information, changed
compatibility, resolved findings, material note revisions, or a changed verdict.
If nothing substantive changes, leave the file **byte-for-byte unchanged**, with
this assessment date intact. If source access fails, preserve verified findings,
disclose the coverage limit, and do not advance the reviewed checkpoint.

The inventory hashes are SHA-256 of the exact decoded GitHub API `body` string
encoded as UTF-8, with existing line endings retained (`null` treated as empty).
They are comparison snapshots, not support certifications.

| Stable version | Published (UTC) | Release `updated_at` (UTC) | SHA-256 of exact API `body` UTF-8 |
| --- | --- | --- | --- |
| [0.147.0](https://github.com/openai/codex/releases/tag/rust-v0.147.0) | 2026-08-07T01:41:49Z | 2026-08-07T01:43:35Z | `694a00e39c80cfb27d387863469fb3b3277195685cd374d5de17475d3de91ac9` |
| [0.148.0](https://github.com/openai/codex/releases/tag/rust-v0.148.0) | 2026-08-18T22:26:03Z | 2026-08-18T22:27:29Z | `02a053b241b90dba7012a6a29a876d4dc48fad6cf6a5cc49a0af3f12e18bb7df` |
| [0.149.0](https://github.com/openai/codex/releases/tag/rust-v0.149.0) | 2026-08-20T21:04:55Z | 2026-08-20T21:06:13Z | `88d409ec767ff7c40095c9e642859ef53326b5c00f90f16d8b9c270c3412f319` |
| [0.149.1](https://github.com/openai/codex/releases/tag/rust-v0.149.1) | 2026-08-24T00:28:28Z | 2026-08-24T00:29:45Z | `dc12f0f81b5a5828eb473aecf359a97db0a8a2c386eb3d974b03084a74ab088e` |
| [0.150.0](https://github.com/openai/codex/releases/tag/rust-v0.150.0) | 2026-08-26T19:37:28Z | 2026-08-26T19:39:18Z | `6532d1b638923d8824635fad6c237c3f731cce4d8993e868663208625dc43d02` |
| [0.150.1](https://github.com/openai/codex/releases/tag/rust-v0.150.1) | 2026-08-27T01:56:54Z | 2026-08-27T01:58:35Z | `cb06eca98c043c93eb0621e4d0adf6604abacc5d6daddaf80642549ecfad2c5c` |
| [0.151.0](https://github.com/openai/codex/releases/tag/rust-v0.151.0) | 2026-08-29T09:55:39Z | 2026-08-29T09:57:02Z | `2cbf2f29290376dffc4d5c0f087c1ab610c8abff485a9d7c45bd8587ea0eeb76` |
| [0.152.0](https://github.com/openai/codex/releases/tag/rust-v0.152.0) | 2026-09-01T01:58:32Z | 2026-09-01T02:13:24Z | `d1a2f2b53c36b22682499571252c19a5212e740832c076bf76cba3466450c940` |
| [0.152.1](https://github.com/openai/codex/releases/tag/rust-v0.152.1) | 2026-09-01T22:33:02Z | 2026-09-01T22:34:23Z | `d905e4684973cbcb9c9c58d6eefaa44f42bbc6d2eef058a36f91281869a98054` |
| [0.153.0](https://github.com/openai/codex/releases/tag/rust-v0.153.0) | 2026-09-03T01:37:38Z | 2026-09-03T01:39:03Z | `db75be3522b08d45fb587f57ddfa56a1018602a6cda72f755154a754575baf35` |
| [0.153.1](https://github.com/openai/codex/releases/tag/rust-v0.153.1) | 2026-09-03T21:02:56Z | 2026-09-03T21:05:14Z | `464cb9c14ba9df13c72cfb7a2eb713e52c5a0d7d7ea9ac14357898025efb38d7` |
| [0.153.2](https://github.com/openai/codex/releases/tag/rust-v0.153.2) | 2026-09-03T23:53:12Z | 2026-09-03T23:54:50Z | `2578123f038057d26f940380b30dc4f3366fd2768e850556607f9dfd8d4fb568` |
| [0.153.3](https://github.com/openai/codex/releases/tag/rust-v0.153.3) | 2026-09-04T19:01:32Z | 2026-09-04T19:02:49Z | `43667145b787f5418e841fcf89223a27a4f42886c1ede237ccd854b833ca670c` |
| [0.153.4](https://github.com/openai/codex/releases/tag/rust-v0.153.4) | 2026-09-04T23:25:48Z | 2026-09-04T23:27:38Z | `a1194b9564911e6739cd8c5045220af094db275bc931e6ba3bc4b9d55caeba52` |
| [0.154.0](https://github.com/openai/codex/releases/tag/rust-v0.154.0) | 2026-09-09T22:35:38Z | 2026-09-09T22:37:29Z | `4f5d66c5c20427f8d40fa709ff8e1418fe945f162e698bffe40459156753fe1c` |
| [0.155.0](https://github.com/openai/codex/releases/tag/rust-v0.155.0) | 2026-09-17T23:14:43Z | 2026-09-17T23:16:01Z | `69603f1b9056fb8443dbb42a5860dceb142d6d7e5c003e864a482ae112016fd8` |
| [0.155.1](https://github.com/openai/codex/releases/tag/rust-v0.155.1) | 2026-09-18T20:03:04Z | 2026-09-18T20:05:11Z | `f7decb7da95a761c488597a109c7eba22bd02f5d8462b52ae6f48f1bd13ccfd5` |
| [0.156.0](https://github.com/openai/codex/releases/tag/rust-v0.156.0) | 2026-09-22T19:51:01Z | 2026-09-22T19:53:19Z | `1669e2f2ac2dc3170c7bd128c1109be3d7b1164b64d93fb91e1926e2c36d8ffc` |
| [0.156.1](https://github.com/openai/codex/releases/tag/rust-v0.156.1) | 2026-09-23T02:41:36Z | 2026-09-23T02:43:57Z | `65c671f209087f35ce0e85c8f12ca960ed3105bfd7bd7b20af7b96afa09080b4` |
| [0.157.0](https://github.com/openai/codex/releases/tag/rust-v0.157.0) | 2026-09-25T02:31:06Z | 2026-09-25T02:32:43Z | `98b092e0dfc624d32a1cd0d5ac35fd94dd76b5727d6ff5fe839c9cf0d5a186d1` |
| [0.157.1](https://github.com/openai/codex/releases/tag/rust-v0.157.1) | 2026-09-26T01:02:31Z | 2026-09-26T01:04:09Z | `50b12f264f22204a90a0b0942c4db54ef0c0a68939a35c41d74f22e5008de90f` |
| [0.158.0](https://github.com/openai/codex/releases/tag/rust-v0.158.0) | 2026-09-28T05:07:23Z | 2026-09-28T05:10:36Z | `378e77ea040b3fd9d75b692dc2239891365ba799c764ef7d1075395495400dfe` |
| [0.159.0](https://github.com/openai/codex/releases/tag/rust-v0.159.0) | 2026-09-29T08:05:42Z | 2026-09-29T08:07:30Z | `f0e1a4faad4a739444fb3d1acd439e4307e9397919e3d0c9723ef12619407284` |
| [0.159.1](https://github.com/openai/codex/releases/tag/rust-v0.159.1) | 2026-09-29T20:32:34Z | 2026-09-29T20:34:26Z | `4d6f87a95d3d93a4576bc1be2498c0cb51dcea3afb0382abd15bac978c8373e5` |
| [0.159.2](https://github.com/openai/codex/releases/tag/rust-v0.159.2) | 2026-09-29T23:57:16Z | 2026-09-30T00:00:27Z | `992a1b912164e14f51807c6a01b4ef1e12950860df6143205c0901047c686a69` |
| [0.159.3](https://github.com/openai/codex/releases/tag/rust-v0.159.3) | 2026-09-30T22:57:34Z | 2026-09-30T22:59:14Z | `a4a6cb2e232bdcb92eaf4313e1ffa83e50228d66e0458f5233ac7d9bbbdfd828` |
| [0.160.0](https://github.com/openai/codex/releases/tag/rust-v0.160.0) | 2026-10-01T20:19:13Z | 2026-10-01T20:21:40Z | `cc1ac8ec35b1ba705cb24ad5223e4bec92f0906dd0f462c46446a64f3d5d7b94` |
| [0.160.1](https://github.com/openai/codex/releases/tag/rust-v0.160.1) | 2026-10-05T18:29:37Z | 2026-10-05T18:31:33Z | `816ce06c6b21a3fe21822f580eb9b68a62f6bfdee3cfd4c44f057d76ce3e6ab5` |
| [0.161.0](https://github.com/openai/codex/releases/tag/rust-v0.161.0) | 2026-10-07T15:58:45Z | 2026-10-07T16:01:20Z | `24a99d4e9e15b7f29ce1245018e3e0cf3b447a890fc2971061ee446a35a67278` |
| [0.162.0](https://github.com/openai/codex/releases/tag/rust-v0.162.0) | 2026-10-08T18:55:59Z | 2026-10-08T18:58:03Z | `2b9c6cef6dc10c0352c3fdbfde5cb49105a6d75326553ad21d7eaae0747a850e` |
| [0.162.1](https://github.com/openai/codex/releases/tag/rust-v0.162.1) | 2026-10-09T19:44:51Z | 2026-10-09T19:47:24Z | `50f8671b5adbd8e0035a385c1b61fb245d5ac8da85bb9541eec4dba119f19ad9` |
| [0.163.0](https://github.com/openai/codex/releases/tag/rust-v0.163.0) | 2026-10-15T21:30:38Z | 2026-10-15T21:33:06Z | `0d6ae6535419b1984583879b4e07387ab4a91498efa52e3dd697a859de82055e` |
| [0.164.0](https://github.com/openai/codex/releases/tag/rust-v0.164.0) | 2026-10-23T04:48:10Z | 2026-10-23T04:50:58Z | `49fc34aefdff50ddbab91f710d39eafbd1ac1167ba8ac186fdd34211addadd1c` |
| [0.165.0](https://github.com/openai/codex/releases/tag/rust-v0.165.0) | 2026-10-27T20:09:38Z | 2026-10-27T20:11:49Z | `ca2487ca0ed88cd77d499a2d7ea9bbf82880707bde94a79ca7d7958aa615fd0f` |
| [0.166.0](https://github.com/openai/codex/releases/tag/rust-v0.166.0) | 2026-10-29T19:47:53Z | 2026-10-29T19:50:20Z | `f67845b2d634b8679cdb4ac0ded4533471d76391bc8a90df2a01f59586168666` |
| [0.167.0](https://github.com/openai/codex/releases/tag/rust-v0.167.0) | 2026-11-06T01:40:00Z | 2026-11-06T01:42:19Z | `1c954a1b3521436a10c1bd5b8c2951db4dee4fad4c1a0e911dfd72ee8ed1bf4f` |
| [0.167.1](https://github.com/openai/codex/releases/tag/rust-v0.167.1) | 2026-11-10T21:32:01Z | 2026-11-10T21:33:57Z | `cc8c16e1701844ff9d66848dae004ee68155a77a6000f98e93ff4987f32b5d54` |
| [0.167.2](https://github.com/openai/codex/releases/tag/rust-v0.167.2) | 2026-11-11T22:44:46Z | 2026-11-11T22:46:17Z | `dfac3dca97f82dc5a09577eb6ed163ef6eabb877e866cd905701535a9302146f` |
| [0.168.0](https://github.com/openai/codex/releases/tag/rust-v0.168.0) | 2026-11-13T03:54:29Z | 2026-11-13T03:56:26Z | `2d98ba4e26fdf59040bb3d9accf2e7f4e85932e92ee03071f22a4c452df10b39` |
| [0.169.0](https://github.com/openai/codex/releases/tag/rust-v0.169.0) | 2026-11-13T08:37:05Z | 2026-11-13T08:39:10Z | `d6cbab2b561d631d647a60f3c6fd7ae3d3f4a5a4c53243fdb35a63b9296a94e3` |
| [0.169.1](https://github.com/openai/codex/releases/tag/rust-v0.169.1) | 2026-11-17T22:21:10Z | 2026-11-17T22:22:49Z | `0b23a867b21b990f3cede569e3f9b22ecdaa606dc817784c61d5f05686127eb7` |
| [0.170.0](https://github.com/openai/codex/releases/tag/rust-v0.170.0) | 2026-11-18T03:40:48Z | 2026-11-18T03:45:39Z | `b3de3d55463e2d7b52e559fedd576e416b977389752595d9072aaa64210249ed` |
| [0.171.0](https://github.com/openai/codex/releases/tag/rust-v0.171.0) | 2026-11-20T00:44:47Z | 2026-11-20T00:47:14Z | `42f191392eadf5e17ccf8ab1a572934d143537643d7062fe7dd40331f9393ef0` |
| [0.172.0](https://github.com/openai/codex/releases/tag/rust-v0.172.0) | 2026-11-24T00:03:55Z | 2026-11-24T00:06:41Z | `6e7016930ddb618da40c4e2f7870bc3b0ea8a63a2ee7b005f11f85d7722a6822` |
| [0.173.0](https://github.com/openai/codex/releases/tag/rust-v0.173.0) | 2026-12-02T02:16:28Z | 2026-12-02T02:19:06Z | `af5b6d3412a4d9a0f39c309f1b6d1e3dccd0212cf5480fb42621bf88e091137c` |
| [0.174.0](https://github.com/openai/codex/releases/tag/rust-v0.174.0) | 2026-12-04T02:05:06Z | 2026-12-04T02:06:59Z | `4d2555d96056c4c27d0b60f346ef3b2e978eecf83fa5b46a0f9b2a8a3979b695` |
| [0.175.0](https://github.com/openai/codex/releases/tag/rust-v0.175.0) | 2026-12-09T01:53:45Z | 2026-12-09T01:56:07Z | `8e9aa3e04e99bf97fd6b87794b3ca26ea139b4dd1847869050c14b355c78f597` |
| [0.176.0](https://github.com/openai/codex/releases/tag/rust-v0.176.0) | 2026-12-10T19:52:23Z | 2026-12-10T19:55:03Z | `d53e4f8eab93dd43556b6443e17a40d11d656e1493592fc6c95847191c2e954b` |
| [0.176.1](https://github.com/openai/codex/releases/tag/rust-v0.176.1) | 2026-12-11T04:46:14Z | 2026-12-11T04:48:01Z | `29a29b075bcfdeee69f7dc1d3f112a745a7f4b76dff8e9f33fcfef73ecaec5ef` |
| [0.177.0](https://github.com/openai/codex/releases/tag/rust-v0.177.0) | 2026-12-11T00:32:06Z | 2026-12-11T00:33:58Z | `ea7a332aa7551ea1e4d7faac0786661db6c62705e003a54d999c78882cc34333` |
| [0.177.1](https://github.com/openai/codex/releases/tag/rust-v0.177.1) | 2026-12-11T05:52:49Z | 2026-12-11T05:55:21Z | `e16dcce160e38f82c78f6d4a8ec474516ab0ebbdff374ef5c5dad3d7ce2f09ac` |
| [0.177.3](https://github.com/openai/codex/releases/tag/rust-v0.177.3) | 2026-12-11T23:26:08Z | 2026-12-11T23:28:18Z | `6d26b2f927e99ad8b46cc7839265a5afad00d6ce75194d36cac2f778d7806e2c` |
| [0.177.4](https://github.com/openai/codex/releases/tag/rust-v0.177.4) | 2026-12-12T21:59:07Z | 2026-12-12T22:01:05Z | `27176b9616771f01488044ddeec0f2b9599f8aa8523c454caaf901d2780a1994` |
| [0.178.0](https://github.com/openai/codex/releases/tag/rust-v0.178.0) | 2026-12-15T22:13:51Z | 2026-12-15T22:15:36Z | `e02c5eb39e2ab11b4a00d1b37e54cc236cb573de2ce2f0095f2fad49681c8bc7` |
| [0.179.0](https://github.com/openai/codex/releases/tag/rust-v0.179.0) | 2026-12-17T22:51:58Z | 2026-12-17T22:54:28Z | `596f4185047dbf99fa939bc319ef89dd01fea5692b1c96a4cceeec421e78cfb0` |

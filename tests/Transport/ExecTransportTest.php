<?php

declare(strict_types=1);

namespace Develate\CodexCli\Tests\Transport;

use Develate\CodexCli\Codex;
use Develate\CodexCli\Tests\Support\FakeTransport;
use Develate\CodexCli\Transport\ExecTransport;
use Develate\CodexCli\Transport\RunMode;
use Develate\CodexCli\Transport\RunRequest;
use Develate\CodexCli\Value\Sandbox;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ExecTransportTest extends TestCase
{
    public function testBuildsStartCommandWithAllSupportedInputs(): void
    {
        $command = (new ExecTransport('/usr/bin/codex'))->command(new RunRequest(
            mode: RunMode::Start,
            threadId: null,
            prompt: 'Fix tests',
            cwd: '/project',
            model: 'gpt-test',
            sandbox: Sandbox::WorkspaceWrite,
            writableDirectories: ['/shared'],
            images: ['/tmp/a.png', '/tmp/b.png'],
        ), '/tmp/schema.json');

        self::assertSame(['/usr/bin/codex', 'exec', '--json', '--color', 'never'], array_slice($command, 0, 5));
        self::assertContains('--cd', $command);
        self::assertContains('workspace-write', $command);
        self::assertSame(2, count(array_keys($command, '--image', true)));
        self::assertSame('Fix tests', $command[array_key_last($command)]);
    }

    #[DataProvider('forkSandboxes')]
    public function testForkAppliesLaunchPermissionsBeforeTheSubcommand(Sandbox $sandbox, string $mode, array $roots, array $flags): void
    {
        $command = (new ExecTransport())->command(new RunRequest(
            mode: RunMode::Fork,
            threadId: 'parent',
            prompt: 'Try another approach',
            cwd: '/project',
            model: 'gpt-test',
            sandbox: $sandbox,
            writableDirectories: $roots,
            images: ['/tmp/a.png', '/tmp/b.png'],
        ), '/tmp/schema.json');

        self::assertSame([
            'codex', 'exec', '--cd', '/project', '--sandbox', $mode, ...$flags,
            'fork', '--json', '--model', 'gpt-test', '--image', '/tmp/a.png', '--image', '/tmp/b.png',
            '--output-schema', '/tmp/schema.json', 'parent', 'Try another approach',
        ], $command);
    }

    public static function forkSandboxes(): iterable
    {
        yield 'read only' => [Sandbox::ReadOnly, 'read-only', [], []];
        yield 'workspace and extra roots' => [
            Sandbox::WorkspaceWrite, 'workspace-write', ['/shared', '/other root'],
            ['--add-dir', '/shared', '--add-dir', '/other root'],
        ];
        yield 'explicit full access' => [Sandbox::FullAccess, 'danger-full-access', [], []];
    }

    public function testResumingAnExistingThreadOverridesOnlyAnExplicitSandbox(): void
    {
        $transport = new FakeTransport();
        $codex = new Codex(binary: PHP_BINARY, execTransport: $transport);
        $codex->resume('thread-1')->run('Continue');
        $codex->resume('thread-1', sandbox: Sandbox::ReadOnly)->run('Restricted');

        $exec = new ExecTransport();
        self::assertSame(['codex', 'exec', 'resume', '--json', 'thread-1', 'Continue'], $exec->command($transport->requests[0]));
        self::assertSame([
            'codex', 'exec', '--sandbox', 'read-only', 'resume', '--json', 'thread-1', 'Restricted',
        ], $exec->command($transport->requests[1]));
    }

    public function testAutomaticResumeKeepsTheForkSandboxAndWritableRoots(): void
    {
        $transport = new FakeTransport();
        $codex = new Codex(binary: PHP_BINARY, execTransport: $transport);
        $parent = $codex->thread(cwd: '/project', sandbox: Sandbox::WorkspaceWrite, writableDirectories: ['/shared']);
        $parent->run('Start');
        $child = $parent->fork();
        $child->run('Branch');
        $child->run('Continue');

        self::assertSame([
            'codex', 'exec', '--sandbox', 'workspace-write', '--add-dir', '/shared',
            'resume', '--json', 'thread-child', 'Continue',
        ], (new ExecTransport())->command($transport->requests[2]));
    }
}

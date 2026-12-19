<?php

declare(strict_types=1);

namespace Develate\CodexCli\Tests;

use Develate\CodexCli\Event\TurnCompleted;
use Develate\CodexCli\Event\TurnFailed;
use Develate\CodexCli\Exception\ProcessFailed;
use Develate\CodexCli\Parser\JsonlEventParser;
use Develate\CodexCli\Process\ProcessResult;
use Develate\CodexCli\Tests\Support\FakeTransport;
use Develate\CodexCli\Thread;
use Develate\CodexCli\Transport\RunMode;
use Develate\CodexCli\Transport\RunRequest;
use Develate\CodexCli\Transport\Transport;
use Develate\CodexCli\Value\Sandbox;
use Develate\CodexCli\Value\Usage;
use PHPUnit\Framework\TestCase;

final class ThreadTest extends TestCase
{
    public function testFirstRunStartsAndFollowingRunResumes(): void
    {
        $transport = new FakeTransport();
        $thread = $this->thread($transport);

        $first = $thread->run('first');
        $second = $thread->run('second');

        self::assertSame('thread-one', $thread->id());
        self::assertSame('answer: first', $first->response);
        self::assertSame(10, $second->usage->inputTokens);
        self::assertSame(RunMode::Start, $transport->requests[0]->mode);
        self::assertSame(RunMode::Resume, $transport->requests[1]->mode);
        self::assertSame('thread-one', $transport->requests[1]->threadId);
    }

    public function testForkCreatesAChildOnItsFirstRun(): void
    {
        $transport = new FakeTransport();
        $thread = $this->thread($transport);
        $thread->run('parent');

        $branch = $thread->fork();
        $branch->run('child');

        self::assertSame(RunMode::Fork, $transport->requests[1]->mode);
        self::assertSame('thread-one', $transport->requests[1]->threadId);
        self::assertSame('thread-child', $branch->id());
        self::assertSame('thread-one', $thread->id());
    }

    public function testGoalFollowUpsStreamPerTurnUsageAndSumAllCountersForTheRun(): void
    {
        $thread = $this->replay(<<<'JSONL'
            {"type":"thread.started","thread_id":"goal"}
            {"type":"turn.started"}
            {"type":"item.completed","item":{"type":"agent_message","id":"a","text":"Working"}}
            {"type":"turn.completed","usage":{"input_tokens":10,"cached_input_tokens":3,"cache_write_input_tokens":1,"output_tokens":5,"reasoning_output_tokens":2}}
            {"type":"turn.started"}
            {"type":"item.completed","item":{"type":"agent_message","id":"b","text":"Finished"}}
            {"type":"turn.completed","usage":{"input_tokens":20,"cached_input_tokens":4,"cache_write_input_tokens":2,"output_tokens":9,"reasoning_output_tokens":3}}
            JSONL);

        $usage = [];
        foreach ($thread->stream('Complete the goal') as $event) {
            if ($event instanceof TurnCompleted) {
                $usage[] = $event->usage;
            }
        }

        self::assertEquals([new Usage(10, 3, 1, 5, 2), new Usage(20, 4, 2, 9, 3)], $usage);
        $result = $thread->result();
        self::assertSame('Finished', $result->response);
        self::assertSame(['Working', 'Finished'], array_column($result->items, 'text'));
        self::assertEquals(new Usage(30, 7, 3, 14, 5), $result->usage);
    }

    public function testSilentFollowUpDoesNotReturnThePreviousTurnsAnswer(): void
    {
        $thread = $this->replay(<<<'JSONL'
            {"type":"thread.started","thread_id":"goal"}
            {"type":"turn.started"}
            {"type":"item.completed","item":{"type":"agent_message","id":"a","text":"Working"}}
            {"type":"turn.completed","usage":{"input_tokens":10}}
            {"type":"turn.started"}
            {"type":"turn.completed","usage":{"input_tokens":10}}
            JSONL);

        $result = $thread->run('Complete the goal');

        self::assertSame('', $result->response);
        self::assertSame(20, $result->usage->inputTokens);
        self::assertSame('Working', $result->items[0]->text);
    }

    public function testFailedFollowUpKeepsCompletedUsageAndReportsTheFailure(): void
    {
        $thread = $this->replay(<<<'JSONL'
            {"type":"thread.started","thread_id":"goal"}
            {"type":"turn.started"}
            {"type":"item.completed","item":{"type":"agent_message","id":"a","text":"Working"}}
            {"type":"turn.completed","usage":{"input_tokens":10,"output_tokens":2}}
            {"type":"turn.started"}
            {"type":"turn.failed","error":{"message":"Goal failed"}}
            JSONL, exitCode: 1);

        try {
            $thread->run('Complete the goal');
            self::fail('Expected the nonzero exit to raise ProcessFailed.');
        } catch (ProcessFailed $error) {
            self::assertSame(1, $error->exitCode);
        }

        $result = $thread->result();
        self::assertSame('', $result->response);
        self::assertEquals(new Usage(inputTokens: 10, outputTokens: 2), $result->usage);
        self::assertInstanceOf(TurnFailed::class, $result->errors()[0]);
        self::assertSame('Goal failed', $result->errors()[0]->message);
    }

    private function replay(string $jsonl, int $exitCode = 0): Thread
    {
        $transport = new class($jsonl, $exitCode) implements Transport {
            public function __construct(private readonly string $jsonl, private readonly int $exitCode)
            {
            }

            public function stream(RunRequest $request): \Generator
            {
                $parser = new JsonlEventParser();
                foreach (explode("\n", $this->jsonl) as $line) {
                    foreach ($parser->parseLine($line) as $event) {
                        yield $event;
                    }
                }

                return new ProcessResult($this->exitCode, '');
            }
        };

        return new Thread($transport, '0.179.0', '/project', null, Sandbox::ReadOnly);
    }

    private function thread(FakeTransport $transport): Thread
    {
        return new Thread($transport, '0.150.1', '/project', null, Sandbox::ReadOnly);
    }
}

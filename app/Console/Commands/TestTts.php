<?php

namespace App\Console\Commands;

use App\Models\Word;
use App\Services\TtsService;
use Illuminate\Console\Command;

class TestTts extends Command
{
    protected $signature = 'tts:test {word? : Word to synthesize (default: beautiful)}';
    protected $description = 'Test TTS generation using edge-tts';

    public function handle(): int
    {
        $wordText = $this->argument('word') ?? 'beautiful';

        $this->info("Testing TTS for word: \"{$wordText}\"");
        $this->info('Python path: ' . config('tts.python_path'));
        $this->info('Voice: ' . config('tts.voice'));

        // Test proc_open directly
        $outputPath = storage_path("app/public/audio/words/test_{$wordText}.mp3");

        if (!is_dir(dirname($outputPath))) {
            mkdir(dirname($outputPath), 0755, true);
        }

        $pythonPath = config('tts.python_path');
        $voice      = config('tts.voice');
        $rate       = config('tts.rate');
        $pitch      = config('tts.pitch');

        $command = [
            $pythonPath,
            '-m', 'edge_tts',
            '--voice', $voice,
            '--rate', $rate,
            '--pitch', $pitch,
            '--text', $wordText,
            '--write-media', $outputPath,
        ];

        $this->line('Command: ' . implode(' ', $command));

        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = proc_open($command, $descriptors, $pipes);

        if (!is_resource($process)) {
            $this->error('proc_open failed to start!');
            return self::FAILURE;
        }

        fclose($pipes[0]);
        $stdout   = stream_get_contents($pipes[1]);
        $stderr   = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exitCode = proc_close($process);

        $this->line("Exit code: {$exitCode}");
        if ($stdout) $this->line("STDOUT: {$stdout}");
        if ($stderr)  $this->warn("STDERR: {$stderr}");

        if ($exitCode === 0 && file_exists($outputPath)) {
            $size = filesize($outputPath);
            $this->info("✅ SUCCESS! File created: {$outputPath} ({$size} bytes)");

            // Also test with a real Word model if one exists
            $dbWord = Word::where('word', $wordText)->first();
            if ($dbWord) {
                $this->info("Found word in DB (ID: {$dbWord->id}). Testing full TtsService...");
                $tts = new TtsService();
                $result = $tts->generateForWord($dbWord);
                $this->info($result ? '✅ TtsService::generateForWord() SUCCESS' : '❌ TtsService::generateForWord() FAILED');
            }

            return self::SUCCESS;
        }

        $this->error('❌ FAILED! File not created.');
        return self::FAILURE;
    }
}

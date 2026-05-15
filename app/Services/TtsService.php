<?php

namespace App\Services;

use App\Models\Word;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TtsService
{
    protected string $pythonPath;
    protected string $voice;
    protected string $rate;
    protected string $pitch;
    protected string $logChannel = 'spellmaster';

    public function __construct()
    {
        $this->pythonPath = config('tts.python_path', 'python');
        $this->voice      = config('tts.voice', 'en-US-AriaNeural');
        $this->rate       = config('tts.rate', '+0%');
        $this->pitch      = config('tts.pitch', '+0Hz');
    }

    /**
     * Generate TTS audio for a word using edge-tts.
     * Saves the MP3 to storage/app/public/audio/words/{word_id}_{slug}.mp3
     *
     * @return bool True on success
     */
    public function generateForWord(Word $word): bool
    {
        $outputDir      = storage_path('app/public/audio/words');
        $outputFilename = $word->id . '_' . Str::slug($word->word) . '.mp3';
        $outputPath     = $outputDir . DIRECTORY_SEPARATOR . $outputFilename;

        // Ensure directory exists
        if (!is_dir($outputDir)) {
            mkdir($outputDir, 0755, true);
        }

        // FIX 5: Hapus file audio lama jika sudah ada (regenerate)
        if (file_exists($outputPath)) {
            unlink($outputPath);
            Log::channel($this->logChannel)->info('TTS: Deleted old audio file for regeneration', ['word' => $word->word, 'path' => $outputPath]);
        }

        // Build command array — proc_open array form, no shell escaping needed on Windows
        $command = [
            $this->pythonPath,
            '-m', 'edge_tts',
            '--voice', $this->voice,
            '--rate', $this->rate,
            '--pitch', $this->pitch,
            '--text', $word->word,
            '--write-media', $outputPath,
        ];

        $success = $this->runCommand($command, $word->word);

        if (!$success || !file_exists($outputPath)) {
            Log::channel($this->logChannel)->error('TTS: File not created after command', [
                'word'        => $word->word,
                'output_path' => $outputPath,
                'file_exists' => file_exists($outputPath),
            ]);
            return false;
        }

        // Save relative path in storage (for asset() access)
        $storagePath = 'audio/words/' . $outputFilename;

        // FIX 4: Auto-publish langsung setelah generate — tidak perlu 2 langkah
        $word->update([
            'audio_path'   => $storagePath,
            'audio_status' => 'published',
            'is_published' => true,
        ]);

        Log::channel($this->logChannel)->info('TTS: Generated & published successfully', [
            'word'         => $word->word,
            'storage_path' => $storagePath,
            'file_size'    => filesize($outputPath),
        ]);

        return true;
    }

    /**
     * Run the command using proc_open for better Windows compatibility.
     */
    protected function runCommand(array $command, string $wordForLog): bool
    {
        Log::channel($this->logChannel)->info('TTS: Running command', [
            'command' => implode(' ', $command),
            'word'    => $wordForLog,
        ]);

        $descriptors = [
            0 => ['pipe', 'r'],  // stdin
            1 => ['pipe', 'w'],  // stdout
            2 => ['pipe', 'w'],  // stderr
        ];

        $process = proc_open($command, $descriptors, $pipes);

        if (!is_resource($process)) {
            Log::channel($this->logChannel)->error('TTS: proc_open failed to start process', ['word' => $wordForLog]);
            return false;
        }

        fclose($pipes[0]);
        $stdout   = stream_get_contents($pipes[1]);
        $stderr   = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);

        $exitCode = proc_close($process);

        if ($exitCode !== 0) {
            Log::channel($this->logChannel)->error('TTS: Command failed', [
                'word'     => $wordForLog,
                'exitCode' => $exitCode,
                'stdout'   => $stdout,
                'stderr'   => $stderr,
            ]);
            return false;
        }

        Log::channel($this->logChannel)->info('TTS: Command succeeded', [
            'word'   => $wordForLog,
            'stdout' => $stdout,
        ]);

        return true;
    }

    /**
     * Generate TTS for multiple words (bulk).
     *
     * @param  \Illuminate\Support\Collection  $words
     * @return array{success: int, failed: int}
     */
    public function generateBulk($words): array
    {
        $success = 0;
        $failed  = 0;

        foreach ($words as $word) {
            if ($this->generateForWord($word)) {
                $success++;
            } else {
                $failed++;
            }
        }

        return compact('success', 'failed');
    }

    /**
     * Get available edge-tts voices curated for spelling bee.
     */
    public function getAvailableVoices(): array
    {
        return [
            'en-US-AriaNeural'    => 'Aria (US Female) — Recommended',
            'en-US-GuyNeural'     => 'Guy (US Male)',
            'en-US-JennyNeural'   => 'Jenny (US Female)',
            'en-GB-SoniaNeural'   => 'Sonia (UK Female)',
            'en-GB-RyanNeural'    => 'Ryan (UK Male)',
            'en-AU-NatashaNeural' => 'Natasha (Australian Female)',
        ];
    }
}

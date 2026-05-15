<x-filament-panels::page>
    <div style="display:flex;flex-direction:column;gap:1rem;">
        <div style="border:1px solid rgba(148,163,184,.16);background:linear-gradient(135deg,rgba(24,24,27,.98),rgba(17,24,39,.96));border-radius:1rem;padding:1.25rem;box-shadow:0 16px 40px rgba(0,0,0,.18);">
            <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1rem;">
                <div>
                    <div style="display:inline-flex;align-items:center;gap:.45rem;padding:.35rem .7rem;border-radius:999px;background:rgba(20,184,166,.1);border:1px solid rgba(45,212,191,.18);color:#99f6e4;font-size:.72rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;">
                        <span style="width:.5rem;height:.5rem;border-radius:999px;background:#2dd4bf;box-shadow:0 0 12px rgba(45,212,191,.6);"></span>
                        Session Logs
                    </div>
                    <div style="margin-top:.75rem;font-size:1.15rem;font-weight:800;color:#f8fafc;">Maintenance Center</div>
                </div>

                <div style="min-width:13rem;border:1px solid rgba(148,163,184,.16);background:rgba(15,23,42,.45);border-radius:.875rem;padding:.85rem 1rem;">
                    <div style="font-size:.7rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#94a3b8;">Status</div>
                    <div style="margin-top:.25rem;font-size:1rem;font-weight:800;{{ ($stats['pruningEnabled'] ?? false) ? 'color:#86efac;' : 'color:#fbbf24;' }}">
                        {{ ($stats['pruningEnabled'] ?? false) ? 'Pruning Enabled' : 'Pruning Disabled' }}
                    </div>
                </div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;">
            <div style="border:1px solid rgba(148,163,184,.16);background:#18181b;border-radius:1rem;padding:1rem;">
                <div style="font-size:.72rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#94a3b8;">Retention</div>
                <div style="margin-top:.45rem;font-size:1.45rem;font-weight:900;color:#f8fafc;">{{ number_format($stats['retentionDays'] ?? 0) }}</div>
                <div style="margin-top:.15rem;font-size:.82rem;color:#a1a1aa;">days</div>
            </div>

            <div style="border:1px solid rgba(148,163,184,.16);background:#18181b;border-radius:1rem;padding:1rem;">
                <div style="font-size:.72rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#94a3b8;">Schedule</div>
                <div style="margin-top:.45rem;font-size:1.45rem;font-weight:900;color:#f8fafc;">{{ $stats['runAt'] ?? '-' }}</div>
                <div style="margin-top:.15rem;font-size:.82rem;color:#a1a1aa;">daily run</div>
            </div>

            <div style="border:1px solid rgba(148,163,184,.16);background:#18181b;border-radius:1rem;padding:1rem;">
                <div style="font-size:.72rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#94a3b8;">Chunk Size</div>
                <div style="margin-top:.45rem;font-size:1.45rem;font-weight:900;color:#f8fafc;">{{ number_format($stats['chunkSize'] ?? 0) }}</div>
                <div style="margin-top:.15rem;font-size:.82rem;color:#a1a1aa;">rows</div>
            </div>

            <div style="border:1px solid rgba(148,163,184,.16);background:#18181b;border-radius:1rem;padding:1rem;">
                <div style="font-size:.72rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#94a3b8;">Cache</div>
                <div style="margin-top:.45rem;font-size:1.45rem;font-weight:900;color:#f8fafc;">{{ number_format($stats['cacheSeconds'] ?? 0) }}</div>
                <div style="margin-top:.15rem;font-size:.82rem;color:#a1a1aa;">seconds</div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;">
            <div style="border:1px solid rgba(148,163,184,.16);background:#18181b;border-radius:1rem;padding:1rem;">
                <div style="font-size:.72rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#94a3b8;">Total Sessions</div>
                <div style="margin-top:.45rem;font-size:1.6rem;font-weight:900;color:#f8fafc;">{{ number_format($stats['totalSessions'] ?? 0) }}</div>
                <div style="margin-top:.2rem;font-size:.82rem;color:#a1a1aa;">{{ number_format($stats['completedSessions'] ?? 0) }} completed / {{ number_format($stats['inProgressSessions'] ?? 0) }} active</div>
            </div>

            <div style="border:1px solid rgba(148,163,184,.16);background:#18181b;border-radius:1rem;padding:1rem;">
                <div style="font-size:.72rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#94a3b8;">Total Answers</div>
                <div style="margin-top:.45rem;font-size:1.6rem;font-weight:900;color:#f8fafc;">{{ number_format($stats['totalAnswers'] ?? 0) }}</div>
                <div style="margin-top:.2rem;font-size:.82rem;color:#a1a1aa;">answer rows</div>
            </div>

            <div style="border:1px solid rgba(148,163,184,.16);background:#18181b;border-radius:1rem;padding:1rem;">
                <div style="font-size:.72rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#94a3b8;">Prunable Sessions</div>
                <div style="margin-top:.45rem;font-size:1.6rem;font-weight:900;color:#f8fafc;">{{ number_format($stats['prunableSessions'] ?? 0) }}</div>
                <div style="margin-top:.2rem;font-size:.82rem;color:#a1a1aa;">before {{ $stats['cutoffAt'] ?? '-' }}</div>
            </div>

            <div style="border:1px solid rgba(148,163,184,.16);background:#18181b;border-radius:1rem;padding:1rem;">
                <div style="font-size:.72rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#94a3b8;">Prunable Answers</div>
                <div style="margin-top:.45rem;font-size:1.6rem;font-weight:900;color:#f8fafc;">{{ number_format($stats['prunableAnswers'] ?? 0) }}</div>
                <div style="margin-top:.2rem;font-size:.82rem;color:#a1a1aa;">cascade cleanup</div>
            </div>
        </div>

        <div style="border:1px solid rgba(148,163,184,.16);background:#18181b;border-radius:1rem;padding:1rem;">
            <div style="font-size:.72rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#94a3b8;">Notes</div>
            <div style="margin-top:.45rem;font-size:.9rem;line-height:1.65;color:#d4d4d8;">
                Dry-run previews cleanup impact. Prune removes old completed sessions using the current retention window.
            </div>
            @if(!empty($stats['oldestPrunableEndedAt']))
                <div style="margin-top:.35rem;font-size:.85rem;color:#a1a1aa;">Oldest eligible session ended at {{ $stats['oldestPrunableEndedAt'] }}.</div>
            @endif
        </div>

        @if($this->lastActionLabel !== '' || $this->commandOutput !== '')
            <div style="border:1px solid rgba(148,163,184,.16);background:#18181b;border-radius:1rem;padding:1rem;">
                <div style="font-size:.72rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#94a3b8;">Last Output</div>
                @if($this->lastActionLabel !== '')
                    <div style="margin-top:.45rem;font-size:.92rem;font-weight:800;color:#f8fafc;">{{ $this->lastActionLabel }}</div>
                @endif
                <pre style="margin:.75rem 0 0;padding:1rem;border-radius:.75rem;background:#0f172a;color:#e2e8f0;font-size:.8rem;line-height:1.65;white-space:pre-wrap;word-break:break-word;overflow:auto;">{{ $this->commandOutput !== '' ? $this->commandOutput : 'No command has been executed yet.' }}</pre>
            </div>
        @endif
    </div>
</x-filament-panels::page>

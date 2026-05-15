<x-filament-widgets::widget>
    <x-filament::section>
        <div style="display:flex;flex-direction:column;gap:1.25rem;">
            <div style="position:relative;overflow:hidden;border-radius:1.4rem;padding:1.35rem 1.4rem;background:
                radial-gradient(circle at top right, rgba(20,184,166,.18), transparent 34%),
                radial-gradient(circle at left center, rgba(245,158,11,.12), transparent 26%),
                linear-gradient(135deg, rgba(15,23,42,.96), rgba(17,24,39,.92));
                border:1px solid rgba(148,163,184,.18);
                box-shadow:inset 0 1px 0 rgba(255,255,255,.03), 0 18px 45px rgba(2,6,23,.28);">

                <div style="position:absolute;inset:auto -30px -42px auto;width:160px;height:160px;border-radius:9999px;background:radial-gradient(circle, rgba(34,197,94,.12), transparent 68%);pointer-events:none;"></div>

                <div style="position:relative;display:flex;flex-direction:column;gap:1rem;">
                    <div style="display:flex;flex-wrap:wrap;gap:1rem;align-items:flex-end;justify-content:space-between;">
                        <div style="min-width:0;flex:1 1 360px;">
                            <div style="display:inline-flex;align-items:center;gap:.55rem;padding:.45rem .8rem;border-radius:9999px;background:rgba(20,184,166,.1);border:1px solid rgba(45,212,191,.18);margin-bottom:.9rem;">
                                <span style="display:inline-flex;width:.6rem;height:.6rem;border-radius:9999px;background:#2dd4bf;box-shadow:0 0 12px rgba(45,212,191,.65);"></span>
                                <span style="font-size:.74rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#99f6e4;">Exam Mode</span>
                            </div>

                            <div style="font-size:1.35rem;line-height:1.2;font-weight:800;color:#f8fafc;letter-spacing:-.02em;">
                                Exam Leaderboard
                            </div>

                            <p style="margin:.55rem 0 0;font-size:.94rem;line-height:1.7;color:rgba(226,232,240,.8);max-width:42rem;">
                                Top 15 students by highest completed exam score in
                                <span style="font-weight:700;color:#ffffff;">{{ $selectedCategoryName }}</span>.
                            </p>
                        </div>

                        <div style="width:100%;max-width:18rem;">
                            <label for="leaderboard-category" style="display:block;margin-bottom:.45rem;font-size:.76rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:rgba(226,232,240,.7);">
                                Filter Category
                            </label>
                            <div style="position:relative;">
                                <select
                                    id="leaderboard-category"
                                    wire:model.live="categoryId"
                                    style="width:100%;appearance:none;border-radius:1rem;border:1px solid rgba(148,163,184,.2);background:rgba(15,23,42,.72);color:#f8fafc;padding:.9rem 2.9rem .9rem 1rem;font-size:.92rem;font-weight:600;outline:none;box-shadow:inset 0 1px 0 rgba(255,255,255,.03);"
                                >
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <span style="position:absolute;right:1rem;top:50%;transform:translateY(-50%);pointer-events:none;color:rgba(226,232,240,.75);font-size:.9rem;">▼</span>
                            </div>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:.75rem;">
                        <div style="padding:.9rem 1rem;border-radius:1rem;background:rgba(15,23,42,.55);border:1px solid rgba(148,163,184,.14);">
                            <div style="font-size:.72rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:rgba(226,232,240,.55);">Ranking Scope</div>
                            <div style="margin-top:.35rem;font-size:1rem;font-weight:700;color:#f8fafc;">Highest Score Wins</div>
                        </div>
                        <div style="padding:.9rem 1rem;border-radius:1rem;background:rgba(15,23,42,.55);border:1px solid rgba(148,163,184,.14);">
                            <div style="font-size:.72rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:rgba(226,232,240,.55);">Entries Shown</div>
                            <div style="margin-top:.35rem;font-size:1rem;font-weight:700;color:#f8fafc;">Top 15 Students</div>
                        </div>
                        <div style="padding:.9rem 1rem;border-radius:1rem;background:rgba(15,23,42,.55);border:1px solid rgba(148,163,184,.14);">
                            <div style="font-size:.72rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:rgba(226,232,240,.55);">Eligibility</div>
                            <div style="margin-top:.35rem;font-size:1rem;font-weight:700;color:#f8fafc;">Completed Exams Only</div>
                        </div>
                    </div>
                </div>
            </div>

            <div style="overflow:hidden;border-radius:1.35rem;border:1px solid rgba(148,163,184,.16);background:linear-gradient(180deg, rgba(15,23,42,.62), rgba(2,6,23,.58));box-shadow:inset 0 1px 0 rgba(255,255,255,.02);">
                <div style="overflow-x:auto;">
                    <table style="width:100%;min-width:760px;border-collapse:separate;border-spacing:0;">
                        <thead>
                            <tr>
                                <th style="padding:1rem 1rem .9rem;text-align:left;font-size:.74rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:rgba(226,232,240,.58);border-bottom:1px solid rgba(148,163,184,.14);">Rank</th>
                                <th style="padding:1rem 1rem .9rem;text-align:left;font-size:.74rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:rgba(226,232,240,.58);border-bottom:1px solid rgba(148,163,184,.14);">Student</th>
                                <th style="padding:1rem 1rem .9rem;text-align:left;font-size:.74rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:rgba(226,232,240,.58);border-bottom:1px solid rgba(148,163,184,.14);">Score</th>
                                <th style="padding:1rem 1rem .9rem;text-align:left;font-size:.74rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:rgba(226,232,240,.58);border-bottom:1px solid rgba(148,163,184,.14);">Accuracy</th>
                                <th style="padding:1rem 1rem .9rem;text-align:left;font-size:.74rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:rgba(226,232,240,.58);border-bottom:1px solid rgba(148,163,184,.14);">Best Streak</th>
                                <th style="padding:1rem 1rem .9rem;text-align:left;font-size:.74rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:rgba(226,232,240,.58);border-bottom:1px solid rgba(148,163,184,.14);">Attempts</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($leaderboard as $entry)
                                @php
                                    $medalStyles = match ($entry['rank']) {
                                        1 => 'background:linear-gradient(135deg,#fbbf24,#f59e0b);color:#3b2f06;box-shadow:0 0 0 4px rgba(251,191,36,.12);',
                                        2 => 'background:linear-gradient(135deg,#e2e8f0,#94a3b8);color:#1e293b;box-shadow:0 0 0 4px rgba(148,163,184,.12);',
                                        3 => 'background:linear-gradient(135deg,#fdba74,#ea580c);color:#431407;box-shadow:0 0 0 4px rgba(251,146,60,.12);',
                                        default => 'background:rgba(20,184,166,.12);color:#99f6e4;box-shadow:0 0 0 1px rgba(45,212,191,.12) inset;',
                                    };
                                @endphp
                                <tr>
                                    <td style="padding:1rem;vertical-align:top;border-bottom:1px solid rgba(148,163,184,.1);">
                                        <div style="display:inline-flex;width:2.4rem;height:2.4rem;align-items:center;justify-content:center;border-radius:9999px;font-size:.92rem;font-weight:800;{{ $medalStyles }}">
                                            {{ $entry['rank'] }}
                                        </div>
                                    </td>
                                    <td style="padding:1rem;vertical-align:top;border-bottom:1px solid rgba(148,163,184,.1);">
                                        <div style="font-size:.98rem;font-weight:700;color:#f8fafc;">{{ $entry['student_name'] }}</div>
                                        <div style="margin-top:.28rem;font-size:.77rem;line-height:1.5;color:rgba(226,232,240,.62);">
                                            {{ $entry['best_correct_count'] }}/{{ $entry['best_total_words'] }} correct
                                        </div>
                                    </td>
                                    <td style="padding:1rem;vertical-align:top;border-bottom:1px solid rgba(148,163,184,.1);">
                                        <div style="display:inline-flex;align-items:center;gap:.45rem;padding:.42rem .72rem;border-radius:9999px;background:rgba(20,184,166,.1);border:1px solid rgba(45,212,191,.16);font-size:.86rem;font-weight:800;color:#99f6e4;">
                                            <span style="display:inline-flex;width:.45rem;height:.45rem;border-radius:9999px;background:#2dd4bf;"></span>
                                            {{ $entry['best_score'] }} pts
                                        </div>
                                    </td>
                                    <td style="padding:1rem;vertical-align:top;border-bottom:1px solid rgba(148,163,184,.1);">
                                        <div style="font-size:.92rem;font-weight:700;color:#f8fafc;">{{ number_format($entry['best_accuracy'], 1) }}%</div>
                                    </td>
                                    <td style="padding:1rem;vertical-align:top;border-bottom:1px solid rgba(148,163,184,.1);">
                                        <div style="display:inline-flex;align-items:center;gap:.35rem;font-size:.9rem;font-weight:700;color:#fcd34d;">
                                            <span style="font-size:.95rem;">🔥</span>
                                            x{{ $entry['best_streak'] }}
                                        </div>
                                    </td>
                                    <td style="padding:1rem;vertical-align:top;border-bottom:1px solid rgba(148,163,184,.1);">
                                        <div style="font-size:.92rem;font-weight:700;color:#e2e8f0;">{{ $entry['attempts'] }}</div>
                                        <div style="margin-top:.22rem;font-size:.74rem;color:rgba(226,232,240,.52);">exam attempts</div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="padding:2.2rem 1.4rem;text-align:center;">
                                        <div style="max-width:24rem;margin:0 auto;padding:1.4rem 1.2rem;border-radius:1.15rem;background:rgba(15,23,42,.5);border:1px dashed rgba(148,163,184,.18);">
                                            <div style="width:3.25rem;height:3.25rem;margin:0 auto .85rem;border-radius:9999px;display:grid;place-items:center;background:rgba(59,130,246,.12);color:#93c5fd;font-size:1.3rem;">🏁</div>
                                            <div style="font-size:1rem;font-weight:700;color:#f8fafc;">Leaderboard is waiting for its first finisher</div>
                                            <div style="margin-top:.45rem;font-size:.86rem;line-height:1.65;color:rgba(226,232,240,.62);">
                                                No completed exam sessions were found for this category yet.
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>

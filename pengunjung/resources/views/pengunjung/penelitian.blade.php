<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ __('site.hero_research_title') }} - TSTH2</title>
    @include('partials.pwa-head')
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ time() }}">
    <!-- Material Symbols -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }

        /* ── Research Registry List ── */
        .research-registry {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .research-entry {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1.25rem;
            display: grid;
            grid-template-columns: 200px 1fr;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
            transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
            cursor: pointer;
            position: relative;
        }

        .research-entry:hover {
            border-color: rgba(22, 78, 63, 0.35);
            box-shadow: 0 12px 32px -4px rgba(22, 78, 63, 0.12);
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .research-entry {
                grid-template-columns: 1fr;
            }
            .research-entry-thumb {
                height: 200px !important;
            }
        }

        /* Kolom kiri: thumbnail */
        .research-entry-thumb {
            position: relative;
            background: #0f172a;
            overflow: hidden;
        }

        .research-entry-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.9;
            transition: opacity 0.3s ease, transform 0.4s ease;
        }

        .research-entry:hover .research-entry-thumb img {
            opacity: 1;
            transform: scale(1.06);
        }

        .thumb-label {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 0.6rem 0.75rem;
            background: linear-gradient(to top, rgba(14, 52, 42, 0.95), transparent);
            color: #ffffff;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* Kolom kanan: konten entry */
        .research-entry-content {
            padding: 1.5rem 1.75rem;
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }

        .entry-top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .research-field-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.72rem;
            font-weight: 800;
            color: #164E3F;
            background: #e8f5e9;
            padding: 0.25rem 0.7rem;
            border-radius: 999px;
            letter-spacing: 0.3px;
        }

        .research-code-badge {
            font-size: 0.7rem;
            font-weight: 700;
            color: #64748b;
            background: #f1f5f9;
            padding: 0.2rem 0.55rem;
            border-radius: 6px;
            font-family: monospace;
        }

        .research-entry-title {
            font-size: 1.22rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.4;
            margin: 0;
            font-family: var(--font-heading, sans-serif);
        }

        /* Highlights pill metrics on the card */
        .card-metrics-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin: 0.35rem 0;
        }

        .metric-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.75rem;
            font-weight: 700;
            color: #164E3F;
            background: rgba(22, 78, 63, 0.07);
            border: 1px solid rgba(22, 78, 63, 0.15);
            padding: 0.3rem 0.65rem;
            border-radius: 8px;
        }

        .metric-pill strong {
            color: #0d342a;
            font-weight: 800;
        }

        .research-meta-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem 1.5rem;
        }

        .research-meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.8rem;
            color: #64748b;
        }

        .research-meta-item strong {
            color: #334155;
            font-weight: 700;
        }

        .research-abstract {
            font-size: 0.9rem;
            color: #475569;
            line-height: 1.65;
            margin: 0.25rem 0 0 0;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .research-entry-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
            padding-top: 0.75rem;
            border-top: 1px dashed #e2e8f0;
        }

        .open-dossier-btn {
            font-size: 0.85rem;
            font-weight: 800;
            color: #164E3F;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .research-entry:hover .open-dossier-btn {
            gap: 10px;
            color: #0d342a;
        }

        /* ── Modal Dossier & Interactive Tabs ── */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

        .dossier-tab-btn {
            padding: 0.65rem 1.15rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f1f5f9;
            color: #64748b;
            white-space: nowrap;
        }

        .dossier-tab-btn:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .dossier-tab-btn.active {
            background: #164E3F;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(22, 78, 63, 0.25);
        }

        /* Stat Grid in Tab 1 */
        .scientific-stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .scientific-stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 1.25rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .scientific-stat-card:hover {
            border-color: #164E3F;
            transform: translateY(-2px);
        }

        .stat-card-badge {
            font-size: 0.68rem;
            font-weight: 800;
            padding: 0.2rem 0.5rem;
            border-radius: 999px;
            display: inline-block;
            margin-bottom: 0.5rem;
        }

        .stat-card-value {
            font-size: 1.45rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
            margin-bottom: 0.25rem;
            font-family: var(--font-heading, sans-serif);
        }

        .stat-card-label {
            font-size: 0.78rem;
            font-weight: 700;
            color: #475569;
            margin-bottom: 0.35rem;
        }

        .stat-card-sub {
            font-size: 0.72rem;
            color: #94a3b8;
            line-height: 1.4;
        }

        /* Comparison Benchmarks in Tab 2 */
        .benchmark-row {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 1.25rem;
            margin-bottom: 1rem;
        }

        .benchmark-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.85rem;
        }

        .benchmark-bar-track {
            height: 10px;
            background: #f1f5f9;
            border-radius: 999px;
            overflow: hidden;
            position: relative;
            margin: 0.35rem 0 0.85rem 0;
        }

        .benchmark-bar-fill-tsth2 {
            height: 100%;
            background: linear-gradient(90deg, #164E3F, #22c55e);
            border-radius: 999px;
            transition: width 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .benchmark-bar-fill-conv {
            height: 100%;
            background: #94a3b8;
            border-radius: 999px;
            transition: width 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Timeline in Tab 4 */
        .roadmap-timeline {
            position: relative;
            padding-left: 1.75rem;
            border-left: 2px solid #e2e8f0;
            margin-left: 0.5rem;
        }

        .roadmap-item {
            position: relative;
            margin-bottom: 2rem;
        }

        .roadmap-item:last-child {
            margin-bottom: 0;
        }

        .roadmap-dot {
            position: absolute;
            left: -2.35rem;
            top: 0.2rem;
            width: 1.25rem;
            height: 1.25rem;
            border-radius: 50%;
            background: #ffffff;
            border: 3px solid #164E3F;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .roadmap-dot.completed {
            background: #164E3F;
            border-color: #164E3F;
        }

        .roadmap-dot.active {
            background: #eab308;
            border-color: #ca8a04;
            box-shadow: 0 0 0 4px rgba(234, 179, 8, 0.2);
        }

        .roadmap-dot.planned {
            background: #ffffff;
            border-color: #cbd5e1;
        }

        /* Parameters Table in Tab 3 */
        .param-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            overflow: hidden;
        }

        .param-table tr:not(:last-child) td {
            border-bottom: 1px solid #f1f5f9;
        }

        .param-table td {
            padding: 1rem 1.25rem;
            font-size: 0.88rem;
        }

        .param-key {
            font-weight: 700;
            color: #334155;
            width: 38%;
            background: #f8faf9;
        }

        .param-val {
            color: #0f172a;
            font-weight: 600;
        }
    </style>
</head>
<body style="background: #f8faf9;">
    @include('partials.navbar')

    <main>
        <!-- Hero Section -->
        @php
            $heroBg = isset($konten['penelitian_hero_bg']) && $konten['penelitian_hero_bg']->image_path
                ? 'background: linear-gradient(135deg, rgba(13, 52, 42, 0.88) 0%, rgba(22, 78, 63, 0.88) 100%), url(' . \App\Services\FilebaseStorage::url($konten['penelitian_hero_bg']->image_path) . ') center/cover no-repeat;'
                : 'background: linear-gradient(135deg, #0d342a 0%, #164E3F 50%, #1c5e4d 100%);';
        @endphp
        <section style="{{ $heroBg }} padding: 5.5rem 1rem 4.5rem 1rem; text-align: center; color: white; position: relative; overflow: hidden;">
            <div class="container" style="position: relative; z-index: 2;">
                <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.12); padding: 0.4rem 1rem; border-radius: 999px; margin-bottom: 1.25rem; backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.2);">
                    <span class="material-symbols-rounded" style="font-size:18px;">science</span>
                    <span style="font-size: 0.78rem; font-weight: 800; letter-spacing: 0.6px; text-transform: uppercase;">
                        Aktivitas &amp; Fasilitas Riset
                    </span>
                </div>
                <h1 style="font-size: clamp(2.4rem, 4.5vw, 3.5rem); margin-bottom: 1rem; color: white; font-family: var(--font-heading, sans-serif); font-weight: 800;">
                    {{ $konten['penelitian_hero_title']->value ?? 'Riset & Laboratorium TSTH2' }}
                </h1>
                <p style="font-size: 1.15rem; max-width: 820px; margin: 0 auto; color: rgba(241,245,249,0.92); line-height: 1.7;">
                    {{ $konten['penelitian_hero_desc']->value ?? 'Infrastruktur dan fasilitas riset terpadu untuk mengembangkan potensi tanaman herbal dan hortikultura Indonesia.' }}
                </p>
            </div>
        </section>

        <!-- Registri Proyek Riset -->
        <section style="padding: 4rem 0;">
            <div class="container">
                <!-- Search & Filters -->
                <div style="max-width: 640px; margin: 0 auto 3rem auto;">
                    <form action="{{ route('penelitian') }}" method="GET" style="display: flex; gap: 0.5rem; background: #ffffff; padding: 0.5rem; border-radius: 999px; box-shadow: 0 10px 30px rgba(14, 52, 42, 0.08); border: 1px solid rgba(22, 78, 63, 0.12);">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="{{ __('site.res_search_placeholder') }}"
                               style="flex: 1; padding: 0.85rem 1.5rem; border: none; outline: none; background: transparent; font-size: 0.95rem; color: #0f172a;">
                        <button type="submit" class="btn btn-primary" style="background: #164E3F; border-radius: 999px; display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.85rem 1.5rem;">
                            <span>{{ __('site.search') }}</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m21 21-4.3-4.3"/><circle cx="11" cy="11" r="8"/></svg>
                        </button>
                    </form>
                </div>

                <!-- Daftar Entri Riset (Research Registry) -->
                <div class="research-registry">
                    @forelse ($penelitianes as $item)
                        @php
                            $isEn = app()->getLocale() === 'en';
                            $rawText = $item->description ?? '';
                            $cleanText = preg_replace('/(?<=[a-z0-9\.\,\)])rn(?=[A-Z0-9])/i', "\n\n", $rawText);
                            $cleanText = str_replace(["\r\n", "\r", "rn\n", "rn"], "\n\n", $cleanText);

                            $peneliti = null;
                            if (preg_match('/Peneliti Utama:\s*(.+)$/m', $cleanText, $pM)) {
                                $peneliti = trim($pM[1]);
                                $cleanText = trim(str_replace($pM[0], '', $cleanText));
                            }

                            $tujuan = null;
                            if (preg_match('/Tujuan:\s*(.+?)(?=(Peneliti Utama:|$))/s', $cleanText, $tM)) {
                                $tujuan = trim($tM[1]);
                                $cleanText = trim(str_replace('Tujuan:' . $tM[1], '', $cleanText));
                                $cleanText = trim(str_replace('Tujuan:', '', $cleanText));
                            }

                            $field      = !empty($item->field) ? $item->field : null;
                            $status     = !empty($item->status_riset) ? $item->status_riset : null;
                            $facility   = !empty($item->facility) ? $item->facility : null;
                            $location   = !empty($item->location) ? $item->location : null;
                            if (!empty($item->peneliti)) {
                                $peneliti = $item->peneliti;
                            }
                            $tujuan     = !empty($item->tujuan) ? $item->tujuan : $tujuan;

                            $metrics    = (is_array($item->metrics)    && count($item->metrics)    > 0) ? $item->metrics    : [];
                            $benchmarks = (is_array($item->benchmarks) && count($item->benchmarks) > 0) ? $item->benchmarks : [];
                            $params     = (is_array($item->params)     && count($item->params)     > 0) ? $item->params     : [];
                            $roadmap    = (is_array($item->roadmap)    && count($item->roadmap)    > 0) ? $item->roadmap    : [];

                            $hasDossier = count($metrics) > 0 || count($benchmarks) > 0 || count($params) > 0 || count($roadmap) > 0;

                            $card_highlights = [];
                            foreach (array_slice($metrics, 0, 3) as $m) {
                                $val   = trim((string) ($m['val'] ?? ''));
                                $label = trim((string) ($m['label'] ?? ''));
                                if ($label !== '' && $val !== '') {
                                    $card_highlights[] = $label . ': ' . $val;
                                } elseif ($val !== '') {
                                    $card_highlights[] = $val;
                                }
                            }
                        @endphp

                        <a href="{{ route('penelitian.show', $item->id) }}" class="research-entry animate-on-scroll" style="text-decoration: none; color: inherit;">

                            {{-- Kolom kiri: thumbnail --}}
                            <div class="research-entry-thumb">
                                <img src="{{ !empty($item->image_path) ? \App\Services\FilebaseStorage::url($item->image_path) : asset('assets/default_hero.jpg') }}"
                                     alt="{{ $item->title }}" loading="lazy">
                                @if(!empty($location))
                                    <div class="thumb-label">{{ \Illuminate\Support\Str::limit($location, 28) }}</div>
                                @endif
                            </div>

                            {{-- Kolom kanan: konten entry --}}
                            <div class="research-entry-content">
                                @if(!empty($field))
                                <div class="entry-top-bar">
                                    <span class="research-field-tag" style="gap: 5px;">
                                        <span class="material-symbols-rounded" style="font-size:14px;">biotech</span> {{ $field }}
                                    </span>
                                </div>
                                @endif

                                <h3 class="research-entry-title">{{ $item->title }}</h3>

                                {{-- Visual highlights badges (hanya dari database) --}}
                                @if(!empty($card_highlights))
                                <div class="card-metrics-row">
                                    @foreach ($card_highlights as $hl)
                                        <span class="metric-pill">
                                            <strong>{{ $hl }}</strong>
                                        </span>
                                    @endforeach
                                </div>
                                @endif

                                @if(!empty($peneliti) || !empty($location))
                                <div class="research-meta-grid">
                                    @if(!empty($peneliti))
                                    <div class="research-meta-item">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                        <span><strong>{{ __('site.res_lead_researcher') }}:</strong> {{ $peneliti }}</span>
                                    </div>
                                    @endif
                                    @if(!empty($location))
                                    <div class="research-meta-item">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                        <span><strong>{{ __('site.res_location_label') }}:</strong> {{ $location }}</span>
                                    </div>
                                    @endif
                                </div>
                                @endif

                                @if(!empty($cleanText))
                                <p class="research-abstract">{{ $cleanText }}</p>
                                @endif

                                <div class="research-entry-footer">
                                    @if(!empty($status))
                                    <span style="font-size: 0.76rem; font-weight: 700; color: #166534; background: #dcfce7; padding: 0.25rem 0.65rem; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px;">
                                        <span class="material-symbols-rounded" style="font-size:13px;">bolt</span> {{ $status }}
                                    </span>
                                    @else
                                    <span></span>
                                    @endif
                                    <span class="open-dossier-btn">
                                        {{ $hasDossier ? __('site.res_open_full_dossier') : ($isEn ? 'View Research Details' : 'Lihat Detail Riset') }}
                                        <span class="material-symbols-rounded" style="font-size:16px;">arrow_forward</span>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div style="text-align: center; padding: 4.5rem 2rem; background: white; border-radius: 1.25rem; color: #64748b; border: 1px solid #e2e8f0;">
                            <span class="material-symbols-rounded" style="font-size: 2.5rem; color: #cbd5e1; display: block; margin-bottom: 1rem;">science</span>
                            <h3 style="color: #0f172a; font-weight: 800; margin-bottom: 0.5rem;">
                                {{ __('site.empty_research') }}
                            </h3>
                            <p>{{ __('site.empty_research_desc') }}</p>
                        </div>
                    @endforelse
                </div>

                @if ($penelitianes->hasPages())
                    <div style="margin-top: 3rem; display: flex; justify-content: center;">
                        {{ $penelitianes->links() }}
                    </div>
                @endif
            </div>
        </section>


    </main>

    @include('partials.footer')
    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
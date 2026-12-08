<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lucky Spin Display</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes rise {
            from {
                opacity: 0;
                transform: translateY(18px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        @keyframes twinkle {

            0%,
            100% {
                opacity: .45
            }

            50% {
                opacity: 1
            }
        }
    </style>
</head>
@php
    $event = ['name' => '', 'company' => 'Seatrium', 'logo' => 'images/logo.png'];

    $draw = $draw ?? 1;
    $eligible = $eligible ?? 0;

    $participants = $participants ?? [];

    $participants = collect($participants)
        ->values()
        ->map(
            fn($item, $index) => is_array($item)
                ? $item
                : [
                    'badge' => 'BDG-' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                    'name' => $item,
                    'position' => '',
                    'department' => '',
                ],
        )
        ->all();

    $recentWinners = $recentWinners ?? [];

    $columns = [
        'badge' => 'Badge ID',
        'name' => 'Name',
        'position' => 'Position',
        'department' => 'Department',
    ];

    $sounds = [
        'intro' => asset('audio/intro.mp3'),
        'draw' => asset('audio/draw.mp3'),
        'winner' => asset('audio/winner.mp3'),
    ];

    $stars =
        '[background-image:radial-gradient(1.5px_1.5px_at_20px_30px,#fff,transparent),radial-gradient(2px_2px_at_90px_140px,#fff,transparent),radial-gradient(1.5px_1.5px_at_160px_60px,#fff,transparent),radial-gradient(2px_2px_at_210px_190px,#fff,transparent),radial-gradient(1px_1px_at_50px_200px,#fff,transparent)] [background-size:240px_240px] [animation:twinkle_4s_ease-in-out_infinite]';
@endphp

<body
    class="cosmic-nebula cosmic-stars h-screen h-dvh overflow-hidden font-normal text-white antialiased [font-family:'Plus_Jakarta_Sans',ui-sans-serif,system-ui,sans-serif]"
    data-display data-draw="{{ $draw }}" data-eligible="{{ $eligible }}" data-winner-slots="{{ $winnerSlots }}"
    data-history="{{ json_encode($recentWinners) }}" data-draw-url="{{ $drawUrl ?? '' }}"
    data-csrf-token="{{ $csrfToken ?? csrf_token() }}" data-intro-sound="{{ $sounds['intro'] }}"
    data-draw-sound="{{ $sounds['draw'] }}" data-winner-sound="{{ $sounds['winner'] }}">
    <div class="{{ $stars }} pointer-events-none absolute inset-0"></div>

    <div class="relative flex h-full flex-col p-3 sm:p-6">
        <div
            class="pointer-events-none absolute inset-3 rounded-[2rem] border-2 border-[#7c9cfc]/70 shadow-[0_0_32px_rgba(124,156,252,.4),inset_0_0_32px_rgba(124,156,252,.2)] sm:inset-6">
        </div>

        <header class="relative flex shrink-0 items-center justify-between gap-3 px-6 pt-4 sm:px-12 sm:pt-6">
            <div class="flex min-w-0 items-center gap-3 sm:gap-4">
                <span
                    class="grid size-12 shrink-0 place-items-center overflow-hidden rounded-2xl bg-white shadow-xl shadow-[#0b153e]/40 sm:size-14">
                    <img src="{{ asset($event['logo']) }}" alt="{{ $event['company'] }}"
                        class="size-full object-contain p-2">
                </span>
                <span
                    class="hidden truncate text-sm font-medium tracking-wider min-[500px]:block sm:text-base">{{ $event['company'] }}</span>
            </div>
            <span
                class="min-w-0 truncate text-xs font-medium tracking-widest text-purple-200 sm:text-sm">{{ $event['name'] }}</span>
        </header>

        <main
            class="relative flex min-h-0 flex-1 flex-col items-center overflow-hidden px-4 text-center [animation:rise_.8s_ease-out_both]">
            <div class="flex h-full min-h-0 w-full min-w-0 flex-col items-center justify-center py-4">
                <p class="shrink-0 text-sm font-semibold tracking-widest text-[#dbe4ff] sm:text-lg">LUCKY DRAW</p>
                <h1
                    class="mt-1 shrink-0 break-words text-2xl font-semibold tracking-tight min-[400px]:text-3xl sm:text-4xl lg:text-5xl">
                    Who will be our next lucky winner?</h1>

                <x-admin.reel :participants="$participants" size="lg"
                    class="mx-auto mt-4 max-w-5xl shrink-0 opacity-0 blur-2xl pointer-events-none transition-all duration-700 sm:mt-6" />

                <button type="button" data-spin
                    class="mt-5 flex h-12 w-full max-w-xs shrink-0 items-center justify-center rounded-xl bg-white px-10 text-sm font-bold text-[#001cff] shadow-lg shadow-[#071552]/40 transition duration-300 hover:-translate-y-0.5 hover:text-[#003eff] hover:shadow-xl hover:shadow-blue-200/40 active:scale-[.98] disabled:pointer-events-none disabled:opacity-60 sm:mt-6 sm:w-auto sm:max-w-none">
                    Draw Winner
                </button>

                <section data-winners-section
                    class="mt-5 hidden min-h-0 w-full min-w-0 max-w-5xl flex-col rounded-2xl border border-[#7c9cfc]/70 bg-[#071552]/55 p-4 text-left shadow-[0_0_24px_rgba(124,156,252,.3)] backdrop-blur-sm [&:not(.hidden)]:flex sm:mt-6 sm:p-5">
                    <div class="flex shrink-0 items-center justify-between gap-3">
                        <h2 class="text-sm font-semibold tracking-widest text-[#dbe4ff]">WINNERS</h2>

                        <button type="button" data-winners-toggle aria-expanded="true"
                            class="inline-flex h-8 items-center justify-center rounded-lg border border-[#7c9cfc]/70 bg-white/10 px-3 text-xs font-semibold tracking-wider text-[#e5ebff] transition duration-300 hover:bg-white/20 active:scale-[.98]">
                            Hide
                        </button>
                    </div>

                    <div data-winners-body
                        class="mt-3 min-h-0 max-h-[13rem] flex-1 overflow-auto overscroll-contain [scrollbar-width:thin] [scrollbar-color:#7c9cfc_transparent]">
                        <table class="w-full min-w-[40rem] text-left text-sm">
                            <thead class="sticky top-0 z-10 bg-[#071552]">
                                <tr class="text-xs font-semibold tracking-wider text-purple-200">
                                    @foreach ($columns as $label)
                                        <th class="whitespace-nowrap px-3 py-2 sm:px-4">{{ $label }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody data-winner-list class="divide-y divide-white/20"></tbody>
                        </table>
                    </div>
                </section>
            </div>
        </main>

        <div data-overlay
            class="pointer-events-none absolute inset-0 z-30 grid place-items-center bg-[#071552]/75 opacity-0 backdrop-blur-sm transition duration-500">
            <div data-card
                class="mx-4 max-w-[calc(100%-2rem)] scale-90 rounded-3xl border-4 border-[#7c9cfc] bg-white px-5 py-8 text-center text-[#0b153e] shadow-[0_0_48px_rgba(0,28,255,.35)] transition duration-500 sm:px-16 sm:py-10">
                <p data-winner-name
                    class="break-words text-3xl font-semibold tracking-tight min-[400px]:text-4xl sm:text-6xl"></p>
                <p data-winner-badge
                    class="mt-3 break-words text-sm font-bold tracking-widest text-[#001cff] sm:mt-4 sm:text-xl">
                </p>
                <p data-winner-department class="mt-2 break-words text-sm font-medium text-slate-600 sm:text-xl"></p>
            </div>
        </div>
    </div>

    <template id="winner-template">
        <tr class="[animation:rise_.5s_ease-out_both]">
            @foreach ($columns as $field => $label)
                <td data-field="{{ $field }}"
                    class="px-3 py-3 sm:px-4 {{ $field === 'badge' ? 'whitespace-nowrap font-semibold' : '' }}">
                </td>
            @endforeach
        </tr>
    </template>

    <script>
        const root = document.querySelector('[data-display]');
        const reel = document.querySelector('[data-reel]');

        if (reel) {
            reel.classList.add('transition-all', 'duration-700', 'opacity-0', 'blur-2xl', 'pointer-events-none');
        }

        const strip = document.querySelector('[data-strip]');
        const triggers = document.querySelectorAll('[data-spin]');
        const spinButtonLabels = new Map([...triggers].map((trigger) => [trigger, trigger.textContent.trim()]));
        const overlay = document.querySelector('[data-overlay]');
        const card = document.querySelector('[data-card]');
        const name = document.querySelector('[data-winner-name]');
        const badge = document.querySelector('[data-winner-badge]');
        const department = document.querySelector('[data-winner-department]');
        const section = document.querySelector('[data-winners-section]');
        const winnersToggle = document.querySelector('[data-winners-toggle]');
        const winnersBody = document.querySelector('[data-winners-body]');
        const list = document.querySelector('[data-winner-list]');
        const template = document.getElementById('winner-template');
        const channel = 'BroadcastChannel' in window ? new BroadcastChannel('lucky-spin') : null;

        const STORAGE_KEY = 'lucky-spin-state';
        const MIN_DURATION = 10;
        const MAX_DURATION = 60;
        const SLOTS_PER_SECOND = 8;
        const END_POWER = 2.4;
        const SPIN_EASING = 'cubic-bezier(0.1, 0.6, 0.25, 1)';

        const spinEasing = () => {
            if (!window.CSS?.supports?.('transition-timing-function', 'linear(0, 1)')) return SPIN_EASING;

            const points = [];
            for (let i = 0; i <= 200; i++) {
                points.push((1 - Math.pow(1 - i / 200, END_POWER)).toFixed(4));
            }

            return `linear(${points.join(', ')})`;
        };

        const FADE_DURATION = 1200;
        const FADE_INTERVAL = 50;
        const INTRO_VOLUME = 0.7;
        const MIN_RATE = 0.5;
        const MAX_RATE = 2;
        const CONFETTI_COLORS = ['#ffffff', '#7c9cfc', '#003eff', '#dbe4ff', '#001cff'];

        let participants = JSON.parse(reel.dataset.participants || '[]');
        let count = participants.length;
        let spinCountdownTimer = null;

        const introSound = new Audio(root.dataset.introSound);
        const drawSound = new Audio(root.dataset.drawSound);
        const winnerSound = new Audio(root.dataset.winnerSound);

        introSound.preload = 'auto';
        drawSound.preload = 'auto';
        winnerSound.preload = 'auto';

        const fades = new Map();

        let confettiTimer = null;
        let unlocked = false;

        const clearFade = (audio) => {
            clearInterval(fades.get(audio));
            fades.delete(audio);
        };

        const stopSound = (audio) => {
            clearFade(audio);
            audio.pause();
            audio.currentTime = 0;
            audio.volume = 1;
            audio.playbackRate = 1;
            audio.loop = false;
        };

        const fadeTo = (audio, target, duration, done) => {
            clearFade(audio);

            const from = audio.volume;
            const steps = Math.max(1, Math.round(duration / FADE_INTERVAL));
            let current = 0;

            const timer = setInterval(() => {
                current += 1;
                audio.volume = Math.min(1, Math.max(0, from + (target - from) * (current / steps)));

                if (current >= steps) {
                    clearFade(audio);
                    done?.();
                }
            }, FADE_INTERVAL);

            fades.set(audio, timer);
        };

        const fadeOut = (audio) => {
            if (audio.paused) {
                stopSound(audio);
                return;
            }

            fadeTo(audio, 0, FADE_DURATION, () => stopSound(audio));
        };

        const startIntro = () => {
            if (!unlocked || state.spinning) return;

            introSound.loop = true;

            if (!introSound.paused) {
                fadeTo(introSound, INTRO_VOLUME, FADE_DURATION);
                return;
            }

            introSound.currentTime = 0;
            introSound.volume = 0;
            introSound.play().catch(() => {});
            fadeTo(introSound, INTRO_VOLUME, FADE_DURATION);
        };

        const playDraw = (seconds) => {
            const length = drawSound.duration;
            const ideal = Number.isFinite(length) && length > 0 ? length / seconds : 1;
            const rate = Math.min(MAX_RATE, Math.max(MIN_RATE, ideal));

            drawSound.currentTime = 0;
            drawSound.volume = 1;
            drawSound.playbackRate = rate;
            drawSound.loop = rate !== ideal;
            drawSound.play().catch(() => {});
        };

        const playWinner = () => {
            winnerSound.currentTime = 0;
            winnerSound.volume = 1;
            winnerSound.play().catch(() => startIntro());
        };

        const stopWinner = () => {
            stopSound(winnerSound);
            startIntro();
        };

        const primeSounds = (audios) => audios.forEach((audio) => {
            audio.muted = true;

            audio.play()
                .then(() => {
                    audio.pause();
                    audio.currentTime = 0;
                })
                .catch(() => {})
                .finally(() => (audio.muted = false));
        });

        const unlockAudio = (event) => {
            if (unlocked) return;

            unlocked = true;

            const isSpin = event.target.closest?.('[data-spin]') ||
                (event.type === 'keydown' && (event.code === 'Space' || event.code === 'Enter'));

            primeSounds(isSpin ? [winnerSound] : [drawSound, winnerSound]);

            if (!isSpin) startIntro();
        };

        const fire = (options) => window.confetti?.({
            colors: CONFETTI_COLORS,
            disableForReducedMotion: true,
            ...options
        });

        const stopConfetti = () => {
            clearInterval(confettiTimer);
            confettiTimer = null;
        };

        const startConfetti = () => {
            stopConfetti();

            confettiTimer = setInterval(() => {
                fire({
                    particleCount: 4,
                    angle: 60,
                    spread: 55,
                    startVelocity: 45,
                    origin: {
                        x: 0,
                        y: 0.75
                    }
                });
                fire({
                    particleCount: 4,
                    angle: 120,
                    spread: 55,
                    startVelocity: 45,
                    origin: {
                        x: 1,
                        y: 0.75
                    }
                });
            }, 160);
        };

        const celebrate = () => {
            fire({
                particleCount: 160,
                spread: 100,
                startVelocity: 45,
                origin: {
                    x: 0.5,
                    y: 0.6
                }
            });

            setTimeout(() => {
                fire({
                    particleCount: 90,
                    angle: 60,
                    spread: 70,
                    startVelocity: 55,
                    origin: {
                        x: 0,
                        y: 0.7
                    }
                });
                fire({
                    particleCount: 90,
                    angle: 120,
                    spread: 70,
                    startVelocity: 55,
                    origin: {
                        x: 1,
                        y: 0.7
                    }
                });
            }, 250);
        };

        const load = () => {
            try {
                return JSON.parse(localStorage.getItem(STORAGE_KEY)) ?? {};
            } catch {
                return {};
            }
        };

        const clampDuration = (value) => {
            const seconds = Math.round(Number(value));
            if (!Number.isFinite(seconds)) return MIN_DURATION;
            return Math.min(MAX_DURATION, Math.max(MIN_DURATION, seconds));
        };

        const saved = load();

        const state = {
            winners: Number(root.dataset.draw) - 1,
            winnerSlots: Number(root.dataset.winnerSlots),
            eligible: Number(root.dataset.eligible),
            slot: count + ((saved.slot ?? 0) % Math.max(count, 1)),
            duration: clampDuration(saved.duration ?? MIN_DURATION),
            history: JSON.parse(root.dataset.history),
            spinning: false,
            current: null,
        };

        const save = () => {
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify({
                    slot: state.slot,
                    duration: state.duration,
                }));
            } catch {
                return;
            }
        };

        const setSpinning = (value) => {
            state.spinning = value;

            triggers.forEach((trigger) => {trigger.disabled = value;});
            if (!value) {
                clearInterval(spinCountdownTimer);
                spinCountdownTimer = null;
                triggers.forEach((trigger) => {
                    trigger.textContent = spinButtonLabels.get(trigger) || 'Draw Winner';
                });
            }
        };

        const applyStats = (stats) => {
            if (!stats) return;
            state.winners = Number(stats.winners);
            state.winnerSlots = Number(stats.winnerSlots);
            state.eligible = Number(stats.eligible);
        };

        const setReelVisibility = (visible) => {
            if (!reel) return;
            if (visible) {
                reel.classList.remove('opacity-0', 'blur-2xl', 'pointer-events-none');
                reel.classList.add('opacity-100', 'blur-none');
            } else {
                reel.classList.add('opacity-0', 'blur-2xl', 'pointer-events-none');
                reel.classList.remove('opacity-100', 'blur-none');
            }
        };

        const setResult = (title, winnerName = '', winnerBadge = '', winnerDepartment = '') => {
            name.textContent = winnerName;
            badge.textContent = winnerBadge;
            department.textContent = winnerDepartment;
            toggleOverlay(title === 'WINNER');
        };

        const showNext = () => {
            setResult('READY TO DRAW', '', '');
            setReelVisibility(false);

        };

        const toggleOverlay = (open) => {
            overlay.classList.toggle('opacity-0', !open);
            overlay.classList.toggle('pointer-events-none', !open);
            card.classList.toggle('scale-90', !open);
            if (open) {
                setReelVisibility(false);
            }
        };

        const moveTo = (slot) => strip.style.setProperty('--slot', slot);

        const jumpTo = (slot) => {
            strip.style.transition = 'none';
            moveTo(slot);
            strip.getBoundingClientRect();
            strip.style.transition = '';
        };

        const shuffle = (arr) => {
            const a = [...arr];
            const buf = new Uint32Array(a.length);
            crypto.getRandomValues(buf);
            for (let i = a.length - 1; i > 0; i--) {
                const j = buf[i] % (i + 1);
                [a[i], a[j]] = [a[j], a[i]];
            }
            return a;
        };

        // Susun ulang participants dan item di reel sesuai urutan badge
        const applyOrder = (badges, requiredCopies = 6) => {
            const byBadge = new Map(participants.map((p) => [String(p.badge), p]));
            participants = badges.map((b) => byBadge.get(String(b))).filter(Boolean);

            const items = [...reel.querySelectorAll('[data-reel-item]')];
            if (!items.length) return;

            const parent = items[0].parentElement;   // simpan dulu sebelum elemen dipindah

            const groups = new Map();
            items.forEach((el) => {
                const key = String(el.dataset.badge);
                if (!groups.has(key)) groups.set(key, []);
                groups.get(key).push(el);
            });

            const fragment = document.createDocumentFragment();

            participants.forEach((p) => {
                const group = groups.get(String(p.badge)) || [];
                while (group.length > requiredCopies) group.pop().remove();
                while (group.length < requiredCopies) group.push(group[0].cloneNode(true));
                groups.set(String(p.badge), group);
            });

            for (let c = 0; c < requiredCopies; c++) {
                participants.forEach((p) => fragment.appendChild(groups.get(String(p.badge))[c]));
            }

            parent.appendChild(fragment);
        };

        const removeParticipantFromReel = (badge) => {
            const normalizedBadge = String(badge);

            reel.querySelectorAll('[data-reel-item]').forEach((item) => {
                if (String(item.dataset.badge) === normalizedBadge) {
                    item.remove();
                }
            });
        };

        const renderHistory = () => {
            const rows = state.history.map((entry) => {
                const row = template.content.firstElementChild.cloneNode(true);
                row.querySelectorAll('[data-field]').forEach((cell) => (cell.textContent = entry[cell.dataset
                    .field] ?? ''));
                return row;
            });

            list.replaceChildren(...rows);
            section.classList.toggle('hidden', !rows.length);
        };

        const startSpinButtonCountdown = (duration) => {
            clearInterval(spinCountdownTimer);
            const endsAt = Date.now() + duration * 1000;
            const update = () => {
                const remaining = Math.max(0, Math.ceil((endsAt - Date.now()) / 1000));
                triggers.forEach((trigger) => {
                    trigger.textContent = remaining > 0 ? String(remaining) : '0';
                });
                if (remaining <= 0) {
                    clearInterval(spinCountdownTimer);
                    spinCountdownTimer = null;
                }
            };

            update();
            spinCountdownTimer = setInterval(update, 100);
        };

        const begin = (data) => {
            if (data.order) {                 // baru
            applyOrder(data.order, data.requiredCopies);
            count = participants.length;
            jumpTo(data.startSlot);
        }
            state.current = data;
            state.slot = data.slot;

            setSpinning(true);
            startSpinButtonCountdown(Number(data.duration));
            toggleOverlay(false);
            setReelVisibility(true);
            strip.style.transitionTimingFunction = spinEasing();
            strip.style.transitionDuration = `${data.duration}s`;
            moveTo(data.slot);
            startConfetti();

            stopSound(winnerSound);
            stopSound(drawSound);
            fadeOut(introSound);
            playDraw(data.duration);

            save();
        };

        const spin = async () => {
            if (state.spinning || count <= 0) {
                return;
            }

            // if (state.winners >= state.winnerSlots) {
            //     await Swal.fire({
            //         icon: 'info',
            //         title: 'Drawing selesai',
            //         text: 'Semua slot hadiah telah digunakan.',
            //     });

            //     return;
            // }

            setSpinning(true);

            try {
                const order = shuffle(participants.map((p) => String(p.badge)));

                const response = await fetch(root.dataset.drawUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': root.dataset.csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ participant_badges: order }),
                });
                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'The draw could not be completed.');
                }

                const index = Number(result.index);
                if (!Number.isInteger(index) || !order[index]) {
                    throw new Error('The draw index does not match the participant reel. Refresh the page and try again.');
                }

                const found = participants.find((p) => String(p.badge) === order[index]);
                const winner = { ...found, draw: state.winners + 1 };

                const distance = Math.round(state.duration * SLOTS_PER_SECOND);
                const start = count + ((((index - distance) % count) + count) % count);
                const slot = start + distance;
                const requiredCopies = Math.ceil((slot + 1) / count);

                const data = {
                    type: 'spin',
                    order,
                    startSlot: start,
                    slot,
                    requiredCopies,
                    winner,
                    draw: winner.draw,
                    duration: state.duration,
                };

                begin(data);
                channel?.postMessage(data);
            } catch (error) {
                setSpinning(false);
                await Swal.fire({
                    icon: 'error',
                    title: 'Draw failed',
                    text: error.message,
                    confirmButtonColor: '#001cff',
                });
            }
        };

        const reveal = () => {
            if (!state.current) {
                setSpinning(false);
                return;
            }

            const {
                winner,
                draw,
                stats,
                // participants: serverParticipants
            } = state.current;

            const entry = {
                draw,
                ...winner
            };

            setResult(
                'WINNER',
                winner.name,
                `BADGE ID: ${winner.badge}`,
                winner.department || 'Department not set'
            );

            const winnerIndex = participants.findIndex(
                (participant) => String(participant.badge) === String(winner.badge)
            );

            participants = participants.filter(
                (participant) =>
                    String(participant.badge) !== String(winner.badge)
            );

            count = participants.length;

            removeParticipantFromReel(winner.badge);

            // if (Array.isArray(serverParticipants)) {
            //     participants = serverParticipants.filter(
            //         (participant) =>
            //             String(participant.badge) !== String(winner.badge)
            //     );

            //     count = participants.length;
            // }

            state.history = [
                entry,
                ...state.history.filter(
                    (item) =>
                        String(item.badge) !== String(winner.badge)
                )
            ];

            if (stats) {
                applyStats(stats);
            } else {
                state.winners += 1;
                state.eligible = Math.max(
                    0,
                    state.eligible - 1
                );
            }

            if (count > 0) {
                state.slot = (winnerIndex >= 0 ? winnerIndex : 0) % count;
            } else {
                state.slot = 0;
            }

            state.current = null;

            if (count > 0) {
                jumpTo(state.slot);
            }

            renderHistory();
            setSpinning(false);
            stopConfetti();
            fadeOut(drawSound);
            playWinner();
            celebrate();
            save();
        };

        const removeWinner = (badgeId, stats = null) => {
            if (state.spinning) return;

            state.history = state.history.filter((item) => item.badge !== badgeId);
            state.winners = stats?.winners ?? Math.max(0, state.winners - 1);
            state.eligible = stats?.eligible ?? state.eligible + 1;

            toggleOverlay(false);
            stopWinner();
            renderHistory();
            save();
        };

        const TABLE_HIDDEN_KEY = 'lucky-spin-table-hidden';

        const setTableHidden = (hidden) => {
            winnersBody.classList.toggle('hidden', hidden);
            winnersToggle.textContent = hidden ? 'Show' : 'Hide';
            winnersToggle.setAttribute('aria-expanded', String(!hidden));

            try {
                localStorage.setItem(TABLE_HIDDEN_KEY, hidden ? '1' : '0');
            } catch {
                // abaikan kalau penyimpanan tidak tersedia
            }
        };

        winnersToggle.addEventListener('click', () => {
            setTableHidden(!winnersBody.classList.contains('hidden'));
            winnersToggle.blur();   // supaya Space/Enter tetap untuk Draw, bukan menekan tombol ini
        });

        try {
            if (localStorage.getItem(TABLE_HIDDEN_KEY) === '1') setTableHidden(true);
        } catch {
            // abaikan
        }

        setSpinning(false);
        jumpTo(state.slot);
        renderHistory();

        channel?.addEventListener('message', ({
            data
        }) => {
            if (data.type === 'spin') begin(data);
            if (data.type === 'remove') removeWinner(data.badge, data.stats);
            if (data.type === 'refresh') window.location.reload();
            if (data.type === 'duration') state.duration = clampDuration(data.value);
        });

        window.addEventListener('storage', (event) => {
            if (event.key !== STORAGE_KEY) return;

            const next = load();
            if (next.duration !== undefined) state.duration = clampDuration(next.duration);
        });

        document.addEventListener('pointerdown', unlockAudio, true);
        winnerSound.addEventListener('ended', () => startIntro());
        document.addEventListener('keydown', unlockAudio, true);

        triggers.forEach((trigger) => trigger.addEventListener('click', async () => {
            if (state.spinning || count <= 0) return;

            const originalLabel = trigger.textContent;
            trigger.disabled = true;

            try {
                for (let seconds = 5; seconds >= 1; seconds--) {
                    trigger.textContent = String(seconds);
                    await new Promise((resolve) => setTimeout(resolve, 1000));
                }

                await spin();
            } finally {
                if (!state.spinning) trigger.textContent = originalLabel;
                trigger.disabled = state.spinning || count <= 0;
            }
        }));

        document.addEventListener('keydown', (event) => {
            if (event.code === 'Space' || event.code === 'Enter') {
                event.preventDefault();
                spin();
            }
        });

        strip.addEventListener('transitionend', (event) => {
            if (event.target === strip && event.propertyName === 'transform' && state.spinning) {
                if (reel) {
                    reel.style.transition = 'none';
                    reel.classList.add('opacity-0', 'blur-2xl', 'pointer-events-none');
                    reel.classList.remove('opacity-100', 'blur-none');
                }
                reveal();
            }
        });

        overlay.addEventListener('click', () => {
            toggleOverlay(false);
            stopWinner();
        });
    </script>
</body>

</html>

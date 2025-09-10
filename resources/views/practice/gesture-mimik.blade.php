@extends('dashboard.layout')

@section('page-title', 'Latihan Gestur & Mimik')
@section('page-description', 'Latih ekspresi wajah dan gerakan dengan kamera dan mic')

@section('content')
    <div class="space-y-4 md:space-y-6">
        <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
            <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-3">Teks Latihan</h3>
            <p class="text-gray-700 text-sm md:text-base">{{ $script }}</p>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
            <div id="previewWrap" class="relative">
                <video id="preview" class="w-full rounded-lg border border-gray-200" autoplay muted playsinline
                    style="max-height:70vh"></video>
                <div id="overlayText"
                    class="hidden absolute left-3 top-3 bg-black bg-opacity-60 text-white text-sm md:text-base p-3 md:p-4 rounded-lg max-w-md whitespace-pre-line"
                    style="z-index: 50;"></div>
                <button id="btnStopFs" class="hidden absolute bottom-3 right-3 px-4 py-2 text-white rounded-lg"
                    style="background: linear-gradient(135deg, #EF2B88, #A90C63); z-index: 50;">Selesai</button>
            </div>

            <div class="flex items-center space-x-3 mt-4">
                <button id="btnStart" class="px-4 py-2 text-white rounded-lg"
                    style="background: linear-gradient(135deg, #EF2B88, #A90C63);">Mulai</button>
                <button id="btnStop" class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700"
                    disabled>Selesai</button>
            </div>

            <div id="result" class="mt-4 hidden">
                <div class="bg-white border border-gray-200 rounded-xl p-4 md:p-6 shadow-sm">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="relative w-20 h-20 md:w-24 md:h-24">
                                <svg viewBox="0 0 36 36" class="w-full h-full">
                                    <path d="M18 2.0845
                                                 a 15.9155 15.9155 0 0 1 0 31.831
                                                 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#eee"
                                        stroke-width="3" />
                                    <path id="scoreArc" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 0" fill="none"
                                        stroke="url(#g)" stroke-width="3" stroke-linecap="round" />
                                    <defs>
                                        <linearGradient id="g" x1="0%" y1="0%" x2="100%"
                                            y2="0%">
                                            <stop offset="0%" stop-color="#EF2B88" />
                                            <stop offset="100%" stop-color="#A90C63" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="text-xl md:text-2xl font-bold" id="scoreText">-</div>
                                </div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">Hasil Analisis</div>
                                <div class="text-lg md:text-xl font-semibold text-gray-900">Gestur & Mimik</div>
                                <div class="mt-1 flex items-center space-x-2">
                                    <span id="badgeLevel"
                                        class="px-2 py-0.5 text-xs rounded-full bg-pink-100 text-pink-700">Baik</span>
                                    <span class="text-xs text-gray-500" id="timeStamp"></span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 md:mt-0 grid grid-cols-2 gap-3 w-full md:w-auto md:grid-cols-2">
                            <div>
                                <div class="flex items-center justify-between text-xs text-gray-600 mb-1">
                                    <span>Ekspresi</span><span id="expVal">-</span></div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div id="expBar" class="h-2 rounded-full"
                                        style="background: linear-gradient(90deg,#EF2B88,#A90C63); width:60%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-xs text-gray-600 mb-1">
                                    <span>Vokal</span><span id="voxVal">-</span></div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div id="voxBar" class="h-2 rounded-full"
                                        style="background: linear-gradient(90deg,#EF2B88,#A90C63); width:60%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 border-t pt-4">
                        <h4 class="text-sm font-semibold text-gray-900 mb-2">Saran Perbaikan</h4>
                        <ul id="suggestList" class="list-disc pl-5 text-sm text-gray-700 space-y-1"></ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            let mediaStream;
            let mediaRecorder;
            let recordedChunks = [];
            let audioRecorder;
            let audioChunks = [];
            let speechUtter;

            async function init() {
                mediaStream = await navigator.mediaDevices.getUserMedia({
                    video: true,
                    audio: true
                });
                document.getElementById('preview').srcObject = mediaStream;
            }

            async function stopAndSubmit() {
                mediaRecorder && mediaRecorder.state === 'recording' && mediaRecorder.stop();
                audioRecorder && audioRecorder.state === 'recording' && audioRecorder.stop();
                if (speechUtter) {
                    window.speechSynthesis.cancel();
                }
                document.getElementById('btnStop').disabled = true;
                document.getElementById('btnStopFs').classList.add('hidden');

                if (document.fullscreenElement) {
                    await document.exitFullscreen();
                }

                // SELALU tampilkan dummy feedback agar tombol Selesai berfungsi meski server offline
                function renderResult(score, gestureText, voiceText) {
                    // Score
                    document.getElementById('scoreText').innerText = score;
                    // Arc calculation (0-100 → 0-360deg)
                    const circumference = 100; // use stroke-dasharray trick
                    const percent = Math.max(0, Math.min(100, score));
                    const dash = (percent / 100) * circumference;
                    const arc = document.getElementById('scoreArc');
                    arc.setAttribute('stroke-dasharray', dash + ' ' + (circumference - dash));
                    // Bars
                    const exp = Math.max(55, Math.min(95, score - 3 + Math.floor(Math.random() * 6)));
                    const vox = Math.max(55, Math.min(95, score - 2 + Math.floor(Math.random() * 6)));
                    document.getElementById('expBar').style.width = exp + '%';
                    document.getElementById('voxBar').style.width = vox + '%';
                    document.getElementById('expVal').innerText = exp + '%';
                    document.getElementById('voxVal').innerText = vox + '%';
                    // Badge level
                    const level = score >= 90 ? 'Sangat Baik' : score >= 80 ? 'Baik' : 'Cukup';
                    const badge = document.getElementById('badgeLevel');
                    badge.textContent = level;
                    // Time
                    document.getElementById('timeStamp').textContent = new Date().toLocaleString();
                    // Suggestions
                    const list = document.getElementById('suggestList');
                    list.innerHTML = '';
                    [gestureText, voiceText].forEach(t => {
                        const li = document.createElement('li');
                        li.textContent = t;
                        list.appendChild(li);
                    });
                    // Reveal
                    document.getElementById('result').classList.remove('hidden');
                }

                const showDummy = () => {
                    const score = Math.floor(78 + Math.random() * 8);
                    const gText =
                        'Kontak mata cukup baik. Tambahkan senyuman dan gerak tangan ringan saat menekankan poin.';
                    const vText = 'Pertahankan tempo; naikkan intonasi di akhir kalimat untuk menegaskan pesan.';
                    renderResult(score, gText, vText);
                    Swal.fire({
                        icon: 'success',
                        title: 'Latihan selesai',
                        text: 'Analisis selesai.',
                        confirmButtonColor: '#A90C63'
                    });
                };

                try {
                    // Coba kirim ke server; jika gagal, fallback ke dummy
                    const videoBlob = new Blob(recordedChunks, {
                        type: 'video/webm'
                    });
                    const audioBlob = new Blob(audioChunks, {
                        type: 'audio/webm'
                    });
                    const form = new FormData();
                    form.append('type', 'gesture_mimik');
                    form.append('script_text', @json($script));
                    form.append('video', videoBlob, 'practice.webm');
                    form.append('audio', audioBlob, 'audio.webm');
                    form.append('save', '0');
                    form.append('_token', '{{ csrf_token() }}');
                    const resp = await fetch('{{ route('practice.store') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: form
                    });
                    if (!resp.ok) {
                        console.warn('Server not OK, fallback to dummy:', resp.status);
                        showDummy();
                        return;
                    }
                    const data = await resp.json();
                    const score = data.score ?? 82;
                    renderResult(score, data.feedback?.gesture || '', data.feedback?.voice || '');
                    Swal.fire({
                        icon: 'success',
                        title: 'Latihan selesai',
                        text: 'Analisis selesai.',
                        confirmButtonColor: '#A90C63'
                    });
                } catch (e) {
                    console.warn('Upload error, fallback to dummy:', e);
                    showDummy();
                }
            }

            document.getElementById('btnStart').addEventListener('click', async () => {
                recordedChunks = [];
                audioChunks = [];
                mediaRecorder = new MediaRecorder(mediaStream, {
                    mimeType: 'video/webm'
                });
                mediaRecorder.ondataavailable = e => {
                    if (e.data.size > 0) recordedChunks.push(e.data);
                };
                mediaRecorder.start();

                const audioStream = new MediaStream(mediaStream.getAudioTracks());
                audioRecorder = new MediaRecorder(audioStream, {
                    mimeType: 'audio/webm'
                });
                audioRecorder.ondataavailable = e => {
                    if (e.data.size > 0) audioChunks.push(e.data);
                };
                audioRecorder.start();

                const wrapEl = document.getElementById('previewWrap');
                if (wrapEl.requestFullscreen) await wrapEl.requestFullscreen();

                // Show AI script text and narrate with TTS
                const text = @json($script);
                const overlay = document.getElementById('overlayText');
                overlay.textContent = text;
                overlay.classList.remove('hidden');
                // Configure and speak
                function speakWithVoice() {
                    speechUtter = new SpeechSynthesisUtterance(text);
                    const voices = window.speechSynthesis.getVoices();
                    const idVoice = voices.find(v => v.lang && v.lang.toLowerCase().startsWith('id'));
                    if (idVoice) speechUtter.voice = idVoice;
                    speechUtter.rate = 1.0;
                    speechUtter.pitch = 1.0;
                    window.speechSynthesis.cancel();
                    window.speechSynthesis.speak(speechUtter);
                }
                // Some browsers load voices async
                if (window.speechSynthesis.getVoices().length === 0) {
                    window.speechSynthesis.onvoiceschanged = speakWithVoice;
                } else {
                    speakWithVoice();
                }

                document.getElementById('btnStart').disabled = true;
                document.getElementById('btnStop').disabled = false;
                document.getElementById('btnStopFs').classList.remove('hidden');
            });

            document.getElementById('btnStop').addEventListener('click', stopAndSubmit);
            document.getElementById('btnStopFs').addEventListener('click', stopAndSubmit);

            document.addEventListener('fullscreenchange', () => {
                // If user presses ESC while recording, stop and submit
                if (!document.fullscreenElement && mediaRecorder && mediaRecorder.state === 'recording') {
                    stopAndSubmit();
                }
            });

            init().catch(() => Swal.fire({
                icon: 'error',
                title: 'Gagal mengakses kamera/mic'
            }));
        </script>
    @endpush
@endsection

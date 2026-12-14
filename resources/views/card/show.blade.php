@extends('layouts.app')

@section('title','การ์ดถึง'.$to)

@section('content')
  <!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>การ์ดอวยพรถึง {{ $to }} - LINE Rangers 9★ Hyper</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,600;0,700;0,900;1,900&family=Orbitron:wght@700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Kanit', sans-serif;
            background: radial-gradient(circle at 50% 20%, #1e1b4b 0%, #090d16 65%, #000000 100%);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* ลายตาราง Cyber Arena ด้านหลัง */
        .bg-grid {
            position: fixed;
            inset: 0;
            background-image: 
                linear-gradient(rgba(56, 189, 248, 0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(56, 189, 248, 0.06) 1px, transparent 1px);
            background-size: 36px 36px;
            pointer-events: none;
            z-index: 0;
        }

        .font-game {
            font-family: 'Orbitron', sans-serif;
        }

        /* กรอบการ์ดระดับ 9 ดาว Hyper */
        .hyper-card {
            background: linear-gradient(165deg, #111827 0%, #030712 100%);
            border: 3px solid #fbbf24;
            border-radius: 24px;
            box-shadow: 
                0 0 0 3px #78350f,
                0 0 45px rgba(245, 158, 11, 0.45),
                inset 0 0 30px rgba(220, 38, 38, 0.3);
            position: relative;
            animation: cardAppear 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes cardAppear {
            0% { opacity: 0; transform: scale(0.85) translateY(20px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }

        /* ออร่าเรืองแสงรอบการ์ด */
        .hyper-card::before {
            content: '';
            position: absolute;
            inset: -6px;
            border-radius: 28px;
            background: linear-gradient(45deg, #f59e0b, #dc2626, #38bdf8, #a855f7, #f59e0b);
            background-size: 300% 300%;
            z-index: -1;
            opacity: 0.8;
            filter: blur(8px);
            animation: auraFlow 4s ease infinite;
        }

        @keyframes auraFlow {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        /* ตัวหนังสือสีทองไล่เฉด */
        .text-gold-gradient {
            background: linear-gradient(180deg, #ffffff 0%, #fde047 50%, #f59e0b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 3px 0 #450a0a);
        }

        /* ดาว 9 ดวงสีรุ้ง */
        .rainbow-stars {
            background: linear-gradient(90deg, #fde047, #f472b6, #38bdf8, #a3e635, #fde047);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: rainbowMove 3s linear infinite;
        }

        @keyframes rainbowMove {
            to { background-position: 200% center; }
        }

        /* กล่องข้อความคำอวยพร (Skill Description Box) */
        .wish-box {
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.95) 0%, rgba(30, 27, 75, 0.85) 100%);
            border: 1.5px solid rgba(251, 191, 36, 0.4);
            box-shadow: inset 0 0 20px rgba(0, 0, 0, 0.8);
            position: relative;
        }

        /* ปุ่มสร้างการ์ดใหม่ */
        .btn-rematch {
            background: linear-gradient(180deg, #2563eb 0%, #1d4ed8 50%, #1e3a8a 100%);
            border: 2px solid #93c5fd;
            box-shadow: 0 5px 0 #172554, 0 0 20px rgba(59, 130, 246, 0.5);
            transition: all 0.12s ease;
        }

        .btn-rematch:hover {
            filter: brightness(1.15);
            transform: translateY(-2px);
            box-shadow: 0 7px 0 #172554, 0 0 25px rgba(96, 165, 250, 0.8);
        }

        .btn-rematch:active {
            transform: translateY(3px);
            box-shadow: 0 2px 0 #172554;
        }

        /* เกล็ดน้ำแข็ง/แสงประกาย */
        .ice-shard {
            position: fixed;
            top: -5%;
            background: linear-gradient(180deg, #ffffff, #38bdf8);
            width: 4px;
            height: 12px;
            border-radius: 50%;
            opacity: 0.7;
            pointer-events: none;
            animation: shardFall linear infinite;
            z-index: 1;
        }

        @keyframes shardFall {
            0% { transform: translateY(0) rotate(15deg); opacity: 0.8; }
            100% { transform: translateY(110vh) rotate(45deg); opacity: 0; }
        }
    </style>
</head>
<body class="flex items-center justify-center p-4">

    <div class="bg-grid"></div>
    <div id="ice-container"></div>

    <!-- ตัวการ์ดหลัก (แทนที่ <div class="card"> เดิม) -->
    <div class="card hyper-card relative z-10 w-full max-w-md p-6 text-white">
        
        <!-- แถบหัวการ์ด: ระดับการ์ด & ดาว -->
        <div class="flex justify-between items-center border-b border-amber-500/30 pb-3 mb-4">
            <span class="font-game bg-gradient-to-r from-red-600 to-amber-600 text-white text-[10px] font-black px-2.5 py-1 rounded tracking-widest uppercase shadow">
                ★ X'MAS LIMITED CARD ★
            </span>
            <span class="rainbow-stars text-sm font-black tracking-tighter">
                ★★★★★★★★★
            </span>
        </div>

        <!-- หัวข้อหลัก -->
        <div class="text-center mb-5">
            <h1 class="text-3xl md:text-4xl font-black italic text-gold-gradient tracking-wider uppercase">
                การ์ดอวยพร
            </h1>
            <div class="font-game text-[10px] text-cyan-400 tracking-[0.25em] mt-1">
                HYPER EVOLUTION BLESSING
            </div>
        </div>

        <!-- ส่วนแสดงชื่อผู้รับ (ถึง {{ $to }}) -->
        <div class="bg-gradient-to-r from-transparent via-red-950/80 to-transparent border-y border-amber-500/50 py-3 px-4 mb-5 text-center">
            <div class="font-game text-[10px] text-amber-400 tracking-widest uppercase mb-0.5">
                TARGET RANGER
            </div>
            <h2 class="text-2xl font-black text-white tracking-wide drop-shadow-[0_2px_4px_rgba(0,0,0,0.8)]">
                ถึง <span class="text-amber-300">{{ $to }}</span>
            </h2>
        </div>

        <!-- กล่องข้อความคำอวยพร ({{ $wish }}) -->
        <div class="wish-box rounded-2xl p-5 mb-5">
            <!-- มุมตกแต่งกล่อง -->
            <span class="absolute -top-2.5 left-4 bg-slate-900 border border-amber-500/60 text-amber-400 font-game text-[9px] font-bold px-2 py-0.5 rounded">
                ULTIMATE WISH
            </span>
            <span class="absolute top-2 right-3 text-xl opacity-80">❄️</span>

            <p class="text-slate-100 text-lg md:text-xl font-semibold leading-relaxed text-center break-words py-2">
                "{{ $wish }}"
            </p>
        </div>

        <!-- ส่วนแสดงชื่อผู้ส่ง (จาก {{ $from }}) -->
        <div class="flex items-center justify-between bg-slate-900/90 border border-slate-700 rounded-xl px-4 py-3 mb-6">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-amber-500 to-red-600 flex items-center justify-center text-lg shadow">
                    🎅
                </div>
                <div>
                    <div class="font-game text-[9px] text-slate-400 uppercase tracking-wider">SUMMONED BY</div>
                    <p class="text-cyan-300 font-bold text-base leading-tight">
                        จาก {{ $from }}
                    </p>
                </div>
            </div>
            <div class="font-game text-right">
                <div class="text-[9px] text-slate-500">POWER</div>
                <div class="text-amber-400 text-xs font-black">MAX 999</div>
            </div>
        </div>

        <!-- ปุ่มสร้างการ์ดใหม่ ({{ route('card.index') }}) -->
        <div class="text-center">
            <a href="{{ route('card.index') }}" class="btn-rematch w-full py-3.5 px-6 rounded-xl text-white font-black text-lg italic tracking-wider uppercase flex items-center justify-center gap-2">
                <span>⚡</span>
                <span>สร้างการ์ดใหม่</span>
                <span>🎄</span>
            </a>
        </div>

    </div>

    <script>
        // สร้างเกล็ดน้ำแข็งลอยฉากหลัง
        const iceContainer = document.getElementById('ice-container');
        for (let i = 0; i < 35; i++) {
            const shard = document.createElement('div');
            shard.className = 'ice-shard';
            shard.style.left = Math.random() * 100 + 'vw';
            shard.style.height = (Math.random() * 10 + 6) + 'px';
            shard.style.animationDuration = (Math.random() * 2.5 + 2) + 's';
            shard.style.animationDelay = (Math.random() * 4) + 's';
            iceContainer.appendChild(shard);
        }
    </script>
</body>
</html>

@endsection

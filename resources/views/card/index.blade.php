@extends('layouts.app')

@section('title','สร้างการ์ดอวยพร')

@section('content')
  <!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LINE Rangers 9★ Hyper - Christmas Card</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,700;0,900;1,900&family=Orbitron:wght@700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Kanit', sans-serif;
            /* พื้นหลังโทน Dark Ice Arena สุดเท่ */
            background: radial-gradient(circle at 50% 20%, #1e1b4b 0%, #090d16 65%, #000000 100%);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* ลายตาราง Cyber / Arena จางๆ ด้านหลัง */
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

        /* ฟอนต์ตัวเลขสไตล์เกม */
        .font-game {
            font-family: 'Orbitron', sans-serif;
        }

        /* ตัวหนังสือขอบดำ + เงาเรืองแสง */
        .text-hero {
            background: linear-gradient(180deg, #ffffff 0%, #fde047 55%, #f59e0b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 3px 0 #450a0a) drop-shadow(0 0 12px rgba(251, 191, 36, 0.5));
        }

        /* กรอบการ์ดหลักสไตล์ 9-Star Hyper Ranger */
        .hyper-frame {
            background: linear-gradient(160deg, #111827 0%, #030712 100%);
            border: 3px solid #fbbf24;
            border-radius: 22px;
            box-shadow: 
                0 0 0 3px #78350f,
                0 0 35px rgba(245, 158, 11, 0.35),
                inset 0 0 25px rgba(220, 38, 38, 0.25);
            position: relative;
        }

        /* มุมเหล็กตกแต่งกรอบการ์ด */
        .hyper-frame::before {
            content: '';
            position: absolute;
            inset: -6px;
            border-radius: 26px;
            background: linear-gradient(45deg, #f59e0b, #dc2626, #38bdf8, #f59e0b);
            z-index: -1;
            opacity: 0.75;
            filter: blur(6px);
        }

        /* แถบหัวข้อทรงเฉียงแบบป้าย PVP / Guild Raid */
        .slash-banner {
            background: linear-gradient(90deg, #7f1d1d 0%, #dc2626 50%, #7f1d1d 100%);
            border-top: 2px solid #fde047;
            border-bottom: 2px solid #fde047;
            transform: skewX(-6deg);
            box-shadow: 0 6px 20px rgba(220, 38, 38, 0.5);
        }

        /* ช่องกรอกข้อมูลสไตล์ Dark Sci-Fi */
        .dark-input {
            background: rgba(15, 23, 42, 0.9);
            border: 2px solid #334155;
            border-left: 5px solid #f59e0b;
            border-radius: 10px;
            color: #f8fafc;
            transition: all 0.2s ease;
        }

        .dark-input::placeholder {
            color: #64748b;
        }

        .dark-input:focus {
            outline: none;
            border-color: #fbbf24;
            border-left-color: #ef4444;
            background: #0f172a;
            box-shadow: 0 0 15px rgba(251, 191, 36, 0.3);
        }

        /* ปุ่มกดปล่อยสกิล / Summon สีแดงทองดุดัน */
        .btn-hyper {
            background: linear-gradient(180deg, #ef4444 0%, #b91c1c 50%, #7f1d1d 100%);
            border: 2px solid #fde047;
            box-shadow: 
                0 6px 0 #450a0a,
                0 0 20px rgba(239, 68, 68, 0.6);
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.9);
            transition: all 0.12s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-hyper:hover {
            filter: brightness(1.15);
            box-shadow: 
                0 6px 0 #450a0a,
                0 0 30px rgba(251, 191, 36, 0.8);
            transform: translateY(-2px);
        }

        .btn-hyper:active {
            transform: translateY(4px);
            box-shadow: 0 2px 0 #450a0a;
        }

        /* เอฟเฟกต์แสงวิ่งผ่านปุ่ม */
        .btn-hyper::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transform: skewX(-25deg);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            0% { left: -100%; }
            35% { left: 150%; }
            100% { left: 150%; }
        }

        /* ดาว 9 ดาวสีรุ้งเรืองแสง */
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

        /* เกล็ดน้ำแข็งลอย */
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

    <div class="relative z-10 w-full max-w-md">
        
        <!-- แถบสถานะบนสุดสไตล์ PVP Legend -->
        <div class="flex justify-between items-center mb-3 px-1">
            <div class="flex items-center gap-2 bg-slate-900/90 border border-amber-500/60 px-3 py-1 rounded-md">
                <span class="w-2 h-2 rounded-full bg-red-500 animate-ping"></span>
                <span class="font-game text-amber-400 text-xs font-bold tracking-widest">LEGEND LEAGUE</span>
            </div>
            <div class="font-game text-cyan-400 text-xs font-bold bg-slate-900/90 border border-cyan-500/50 px-3 py-1 rounded-md">
                MINERAL: <span class="text-white">2512</span>
            </div>
        </div>

        <!-- กรอบการ์ดหลัก -->
        <div class="hyper-frame p-5 pt-6">
            
            <!-- ป้ายหัวข้อทรงเฉียง -->
            <div class="slash-banner py-2.5 px-4 text-center mb-5">
                <div class="font-game text-[10px] text-amber-300 tracking-[0.25em] font-bold">
                    LIMITED X'MAS EVOLUTION
                </div>
                <h1 class="text-2xl md:text-3xl font-black italic text-hero tracking-wide uppercase">
                    สร้างการ์ดอวยพร
                </h1>
            </div>

            <!-- การ์ดสเตตัสเรนเจอร์ร่าง 9 ดาว -->
            <div class="flex items-center justify-between bg-gradient-to-r from-slate-900 via-red-950/60 to-slate-900 border border-amber-500/50 rounded-xl p-3 mb-5">
                <div class="flex items-center gap-3">
                    <!-- กรอบอวตารตัวละคร -->
                    <div class="relative w-14 h-14 rounded-lg bg-gradient-to-br from-amber-500 via-red-600 to-slate-900 p-0.5 shadow-lg">
                        <div class="w-full h-full bg-slate-950 rounded-md flex items-center justify-center text-3xl">
                            🐺
                        </div>
                        <span class="font-game absolute -bottom-2 -right-2 bg-gradient-to-r from-amber-400 to-yellow-600 text-black text-[9px] font-black px-1.5 py-0.5 rounded">
                            9★ MAX
                        </span>
                    </div>
                    <div>
                        <div class="text-white font-black text-sm tracking-wide flex items-center gap-1.5">
                            <span>DARK SANTA BROWN</span>
                        </div>
                        <div class="rainbow-stars text-xs font-black tracking-tighter">
                            ★★★★★★★★★
                        </div>
                        <div class="font-game text-[10px] text-cyan-400 mt-0.5">
                            TYPE: DARK / ICE • ATK 99,999
                        </div>
                    </div>
                </div>
            </div>

            <!-- ฟอร์มกรอกข้อมูล -->
            <form action="{{ route('card.index') }}" method="get" class="space-y-4">
                
                <!-- ช่อง: ส่งถึง -->
                <div>
                    <label for="to" class="flex items-center justify-between text-xs font-bold uppercase tracking-wider mb-1.5">
                        <span class="text-amber-400 flex items-center gap-1.5">
                            <span class="font-game bg-amber-500/20 border border-amber-500 text-amber-300 px-1.5 py-0.5 rounded text-[10px]">TARGET</span>
                            ส่งถึง (To)
                        </span>
                        <span class="text-slate-400">ผู้รับสาร</span>
                    </label>
                    <input 
                        type="text" 
                        id="to"
                        name="to" 
                        placeholder="ระบุชื่อเป้าหมายผู้รับการ์ด..." 
                        required 
                        class="dark-input w-full px-4 py-2.5 text-sm font-bold"
                    >
                </div>

                <!-- ช่อง: จาก -->
                <div>
                    <label for="from" class="flex items-center justify-between text-xs font-bold uppercase tracking-wider mb-1.5">
                        <span class="text-cyan-400 flex items-center gap-1.5">
                            <span class="font-game bg-cyan-500/20 border border-cyan-500 text-cyan-300 px-1.5 py-0.5 rounded text-[10px]">RANGER</span>
                            จาก (From)
                        </span>
                        <span class="text-slate-400">ผู้ส่ง</span>
                    </label>
                    <input 
                        type="text" 
                        id="from"
                        name="from" 
                        placeholder="ระบุชื่อโค้ดเนมของคุณ..." 
                        required 
                        class="dark-input w-full px-4 py-2.5 text-sm font-bold"
                    >
                </div>

                <!-- ช่อง: คำอวยพร -->
                <div>
                    <label for="wish" class="flex items-center justify-between text-xs font-bold uppercase tracking-wider mb-1.5">
                        <span class="text-red-400 flex items-center gap-1.5">
                            <span class="font-game bg-red-500/20 border border-red-500 text-red-300 px-1.5 py-0.5 rounded text-[10px]">ULTIMATE</span>
                            คำอวยพร (Wish)
                        </span>
                        <span class="text-slate-400">ข้อความพิเศษ</span>
                    </label>
                    <input 
                        type="text" 
                        id="wish"
                        name="wish" 
                        placeholder="พิมพ์คำอวยพรระดับอัลติเมท..." 
                        required 
                        class="dark-input w-full px-4 py-2.5 text-sm font-bold"
                    >
                </div>

                <!-- ปุ่มกดสร้างการ์ด -->
                <div class="pt-3">
                    <button 
                        type="submit" 
                        class="btn-hyper w-full py-3.5 px-6 rounded-xl text-white font-black text-xl italic tracking-wider uppercase flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <span>⚔️</span>
                        <span>สร้างการ์ดอวยพร</span>
                        <span>🔥</span>
                    </button>
                </div>

            </form>

            <!-- แถบด้านล่างกรอบ -->
            <div class="mt-5 pt-3 border-t border-slate-800 flex justify-between items-center font-game text-[10px] text-slate-500">
                <span>SEASON: WINTER X'MAS</span>
                <span class="text-amber-500/80">HYPER EVOLVED</span>
            </div>
        </div>
    </div>

    <script>
        // สร้างเกล็ดน้ำแข็งพุ่งลงมา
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
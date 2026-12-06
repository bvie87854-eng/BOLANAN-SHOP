<!DOCTYPE html>
<html lang="lo">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BOLANAN SHOP — ຮ້ານຄ້າອອນໄລນ໌ຄຸນນະພາບ</title>
  <!-- โหลดฟอนต์ภาษาลาว Noto Sans Lao และฟอนต์สากล Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Lao:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <!-- โหลด Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Noto Sans Lao"', 'Inter', 'sans-serif'],
            lao: ['"Noto Sans Lao"', 'sans-serif'],
          },
          colors: {
            cream: '#FAF7F2',
            ivory: '#FFFDF9',
            champagne: '#F3ECE1',
            obsidian: '#1C1917',
            charcoal: '#44403C',
            muted: '#78716C',
            gold: {
              DEFAULT: '#B4833E',
              light: '#D4A857',
              dark: '#8C6226',
            },
            rosegold: {
              DEFAULT: '#C07A6C',
              soft: '#F7ECE9',
              dark: '#9A584B',
            }
          },
          boxShadow: {
            boutique: '0 10px 30px -10px rgba(28, 25, 23, 0.08)',
            goldglow: '0 8px 24px -6px rgba(180, 131, 62, 0.25)',
          }
        }
      }
    };
  </script>
  <style>
    body {
      font-family: 'Noto Sans Lao', 'Inter', sans-serif;
      background-color: #FAF7F2;
      color: #1C1917;
      overflow-x: hidden;
    }
    /* ปรับแต่ง Scrollbar ให้ละมุน */
    ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }
    ::-webkit-scrollbar-track {
      background: #F3ECE1;
    }
    ::-webkit-scrollbar-thumb {
      background: #D6C7B2;
      border-radius: 9999px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #B4833E;
    }
    .fade-in {
      animation: fadeIn 0.25s ease-out forwards;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(6px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body class="min-h-screen flex flex-col bg-cream text-obsidian selection:bg-rosegold-soft selection:text-rosegold-dark">

  <!-- แถบแจ้งเตือน Toast (แทน alert()) -->
  <div id="toastContainer" class="fixed top-20 right-4 z-[100] flex flex-col gap-2 max-w-sm w-full pointer-events-none px-2 sm:px-0"></div>

  <!-- แถบนำทางด้านบน (Sticky Navigation Bar) -->
  <header class="sticky top-0 z-40 bg-ivory/95 backdrop-blur-md border-b border-stone-200/80 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-wrap items-center justify-between gap-3 py-3">
        <!-- โลโก้ร้าน BOLANAN SHOP -->
        <button type="button" onclick="switchView('customer')" class="flex items-center gap-3 text-left group focus:outline-none">
          <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-gold to-rosegold flex items-center justify-center text-white shadow-goldglow transition-transform duration-300 group-hover:scale-105">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
          </div>
          <div>
            <div class="flex items-center gap-2">
              <span class="text-lg sm:text-xl font-bold tracking-wide text-obsidian">BOLANAN SHOP</span>
              <span class="hidden sm:inline-block text-[11px] font-medium px-2 py-0.5 rounded-full bg-rosegold-soft text-rosegold-dark border border-rosegold/20">BOUTIQUE</span>
            </div>
            <p class="text-xs text-muted">ຄົບວົງຈອນ ຄວາມງາມ ແຟຊັນ &amp; ເຄື່ອງໃຊ້</p>
          </div>
        </button>

        <!-- ปุ่มสลับหน้าผู้ใช้ / แอดมิน + เลือกสกุลเงิน + ตะกร้าสินค้า -->
        <div class="flex items-center gap-2 sm:gap-3">
          <!-- ตัวเลือกสกุลเงิน -->
          <div class="hidden md:flex items-center bg-champagne rounded-xl p-1 border border-stone-200/70 text-xs font-medium">
            <button type="button" id="curr-LAK" onclick="setCurrency('LAK')" class="px-2.5 py-1.5 rounded-lg transition-all">LAK (₭)</button>
            <button type="button" id="curr-THB" onclick="setCurrency('THB')" class="px-2.5 py-1.5 rounded-lg transition-all">THB (฿)</button>
            <button type="button" id="curr-USD" onclick="setCurrency('USD')" class="px-2.5 py-1.5 rounded-lg transition-all">USD ($)</button>
          </div>

          <!-- สวิตช์หน้าผู้ใช้ / แอดมิน -->
          <div class="flex items-center bg-champagne p-1 rounded-2xl border border-stone-200/80">
            <button
              type="button"
              id="navCustomerBtn"
              onclick="switchView('customer')"
              class="flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 bg-obsidian text-white shadow-sm"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
              </svg>
              <span>ໜ້າຮ້ານ / ຜູ້ໃຊ້</span>
            </button>

            <button
              type="button"
              id="navAdminBtn"
              onclick="handleAdminNavClick()"
              class="flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 text-charcoal hover:text-obsidian"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gold-dark" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              <span>ຜູ້ດູແລລະບົບ (Admin)</span>
            </button>
          </div>

          <!-- ปุ่มเปิดตะกร้าสินค้า -->
          <button
            type="button"
            onclick="openCartDrawer()"
            class="relative flex items-center gap-2 px-3.5 py-2.5 rounded-2xl bg-gradient-to-r from-gold to-gold-dark text-white text-xs sm:text-sm font-semibold shadow-goldglow hover:brightness-105 active:scale-95 transition-all"
            aria-label="ກະຕ່າສິນຄ້າ"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            <span class="hidden sm:inline">ກະຕ່າ</span>
            <span id="cartBadge" class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-white text-gold-dark text-xs font-bold">0</span>
          </button>
        </div>
      </div>

      <!-- แถบเลือกสกุลเงินบนมือถือ -->
      <div class="flex md:hidden items-center justify-between pb-2.5 pt-0.5 border-t border-stone-100 text-xs">
        <span class="text-muted">ສະກຸນເງິນ:</span>
        <div class="flex items-center bg-champagne rounded-xl p-0.5 border border-stone-200/70 font-medium">
          <button type="button" id="m-curr-LAK" onclick="setCurrency('LAK')" class="px-2.5 py-1 rounded-lg transition-all">LAK (₭)</button>
          <button type="button" id="m-curr-THB" onclick="setCurrency('THB')" class="px-2.5 py-1 rounded-lg transition-all">THB (฿)</button>
          <button type="button" id="m-curr-USD" onclick="setCurrency('USD')" class="px-2.5 py-1 rounded-lg transition-all">USD ($)</button>
        </div>
      </div>
    </div>
  </header>

  <!-- เนื้อหาหลักของเว็บไซต์ -->
  <main class="flex-1">

    <!-- =====================================================================
         ส่วนที่ 1: ໜ້າຜູ້ໃຊ້ (CUSTOMER STOREFRONT)
    ====================================================================== -->
    <section id="customerView" class="fade-in">
      <!-- แบนเนอร์ต้อนรับร้าน BOLANAN SHOP -->
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-obsidian via-stone-900 to-stone-800 text-white shadow-boutique border border-gold/30">
          <!-- ตกแต่งวงกลมแสงสีทองและ Rose Gold -->
          <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-gold/20 blur-3xl pointer-events-none"></div>
          <div class="absolute -bottom-24 -left-16 w-72 h-72 rounded-full bg-rosegold/20 blur-3xl pointer-events-none"></div>

          <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center p-6 sm:p-10 lg:p-12">
            <div class="lg:col-span-7 space-y-4">
              <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-gold/40 text-gold-light text-xs sm:text-sm font-medium">
                <span>✨ ຍິນດີຕ້ອນຮັບສູ່</span>
                <span class="font-bold text-white">BOLANAN SHOP</span>
              </div>

              <h1 class="text-2xl sm:text-4xl lg:text-5xl font-bold leading-tight tracking-tight">
                ສິນຄ້າຄຸນນະພາບດີ <br />
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-gold-light via-amber-200 to-rosegold">ຄົບທຸກຄວາມຕ້ອງການ ລາຄາຈັບຕ້ອງໄດ້</span>
              </h1>

              <p class="text-stone-300 text-sm sm:text-base leading-relaxed max-w-2xl">
                ຄັດສັນສິນຄ້າຄຸນນະພາບດີຄົບວົງຈອນ ທັງເຄື່ອງສຳອາງ ສະກິນແຄຣ໌ ແຟຊັນ ເສື້ອຜ້າ ແລະ ເຄື່ອງໃຊ້ປະຈຳວັນ ພ້ອມບໍລິການຈັດສົ່ງທົ່ວປະເທດ ແລະ ລະບົບຣີວິວຈາກຜູ້ໃຊ້ງານຈິງ.
              </p>

              <div class="flex flex-wrap items-center gap-3 pt-2">
                <a href="#catalogSection" class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-gradient-to-r from-gold to-gold-light text-obsidian font-bold text-sm shadow-goldglow hover:brightness-105 transition-all">
                  <span>ເລືອກຊື້ສິນຄ້າເລີຍ</span>
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                  </svg>
                </a>
                <button type="button" onclick="handleAdminNavClick()" class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/20 text-white text-sm font-medium transition-all">
                  <span>ທົດລອງໜ້າ Admin (PIN: 1234)</span>
                </button>
              </div>
            </div>

            <!-- การ์ดไฮไลต์จุดเด่นของร้าน -->
            <div class="lg:col-span-5 grid grid-cols-2 gap-3 sm:gap-4">
              <div class="rounded-2xl bg-white/10 backdrop-blur-sm border border-white/15 p-4">
                <div class="text-2xl mb-1.5">🌿</div>
                <div class="font-semibold text-sm sm:text-base">ສະກິນແຄຣ໌ &amp; ຄວາມງາມ</div>
                <p class="text-xs text-stone-300 mt-1">ອ່ອນໂຍນ ມາດຕະຖານ ດູແລຜິວຢ່າງໝັ້ນໃຈ</p>
              </div>
              <div class="rounded-2xl bg-white/10 backdrop-blur-sm border border-white/15 p-4">
                <div class="text-2xl mb-1.5">👗</div>
                <div class="font-semibold text-sm sm:text-base">ແຟຊັນ &amp; ເສື້ອຜ້າ</div>
                <p class="text-xs text-stone-300 mt-1">ທັນສະໄໝ ໃສ່ສະບາຍ ຫຼາກຫຼາຍສະໄຕລ໌</p>
              </div>
              <div class="rounded-2xl bg-white/10 backdrop-blur-sm border border-white/15 p-4">
                <div class="text-2xl mb-1.5">👜</div>
                <div class="font-semibold text-sm sm:text-base">ເຄື່ອງໃຊ້ທົ່ວໄປ</div>
                <p class="text-xs text-stone-300 mt-1">ກະເປົາ ອຸປະກອນ ແລະ ຂອງໃຊ້ປະຈຳວັນ</p>
              </div>
              <div class="rounded-2xl bg-gradient-to-br from-rosegold/30 to-gold/30 backdrop-blur-sm border border-gold/30 p-4">
                <div class="text-2xl mb-1.5">🚚</div>
                <div class="font-semibold text-sm sm:text-base text-amber-100">ຈັດສົ່ງວ່ອງໄວ</div>
                <p class="text-xs text-stone-200 mt-1">ກວດສອບສິນຄ້າກ່ອນສົ່ງທຸກອໍເດີ</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ส่วนค้นหา กรองหมวดหมู่ และรายการสินค้า -->
      <div id="catalogSection" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        <!-- แถบค้นหาและปุ่มหมวดหมู่ -->
        <div class="bg-ivory rounded-3xl p-4 sm:p-6 border border-stone-200/80 shadow-boutique mb-8">
          <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <!-- ปุ่มกรองหมวดหมู่สินค้า -->
            <div class="flex flex-wrap items-center gap-2" id="categoryButtons">
              <button type="button" data-category="ALL" onclick="selectCategory('ALL')" class="cat-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all bg-obsidian text-white shadow-sm">
                ທັງໝົດ
              </button>
              <button type="button" data-category="ສະກິນແຄຣ໌ & ຄວາມງາມ" onclick="selectCategory('ສະກິນແຄຣ໌ & ຄວາມງາມ')" class="cat-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all bg-champagne text-charcoal hover:bg-stone-200/80">
                ສະກິນແຄຣ໌ &amp; ຄວາມງາມ
              </button>
              <button type="button" data-category="ແຟຊັນ & ເສື້ອຜ້າ" onclick="selectCategory('ແຟຊັນ & ເສື້ອຜ້າ')" class="cat-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all bg-champagne text-charcoal hover:bg-stone-200/80">
                ແຟຊັນ &amp; ເສື້ອຜ້າ
              </button>
              <button type="button" data-category="ເຄື່ອງໃຊ້ທົ່ວໄປ" onclick="selectCategory('ເຄື່ອງໃຊ້ທົ່ວໄປ')" class="cat-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all bg-champagne text-charcoal hover:bg-stone-200/80">
                ເຄື່ອງໃຊ້ທົ່ວໄປ
              </button>
            </div>

            <!-- ช่องค้นหาสินค้า -->
            <div class="relative w-full lg:w-80">
              <input
                type="text"
                id="searchInput"
                oninput="renderStorefront()"
                placeholder="ຄົ້ນຫາຊື່ສິນຄ້າ ຫຼື ລະຫັດ SKU..."
                class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-cream border border-stone-200 focus:border-gold focus:ring-2 focus:ring-gold/20 outline-none text-sm text-obsidian placeholder:text-muted transition-all"
              />
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-muted absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </div>
          </div>

          <!-- แถบสรุปจำนวนสินค้าที่แสดง -->
          <div class="mt-4 pt-3 border-t border-stone-100 flex flex-wrap items-center justify-between gap-2 text-xs text-muted">
            <span id="productCountLabel">ກຳລັງໂຫຼດລາຍການສິນຄ້າ...</span>
            <span>ສະກຸນເງິນຫຼັກ: ກີບລາວ (LAK / ₭)</span>
          </div>
        </div>

        <!-- กริดแสดงการ์ดสินค้า -->
        <div id="productGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6"></div>

        <!-- สถานะเมื่อไม่พบสินค้า -->
        <div id="emptyProductsState" class="hidden text-center py-16 bg-ivory rounded-3xl border border-dashed border-stone-300">
          <div class="text-4xl mb-3">🛍️</div>
          <h3 class="text-lg font-bold text-obsidian">ບໍ່ພົບສິນຄ້າທີ່ທ່ານຄົ້ນຫາ</h3>
          <p class="text-sm text-muted mt-1">ລອງປ່ຽນຄຳຄົ້ນຫາ ຫຼື ເລືອກໝວດໝູ່ "ທັງໝົດ" ອີກຄັ້ງ</p>
          <button type="button" onclick="resetFilters()" class="mt-4 px-5 py-2.5 rounded-xl bg-obsidian text-white text-sm font-semibold hover:bg-stone-800 transition-all">
            ລ້າງຕົວກັ່ນຕອງ
          </button>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         ส่วนที่ 2: ໜ້າຜູ້ດູແລລະບົບ (ADMIN DASHBOARD)
    ====================================================================== -->
    <section id="adminView" class="hidden fade-in max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-8">
      <!-- หัวข้อ Admin Dashboard และปุ่มออกจากระบบ Admin -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-ivory p-6 rounded-3xl border border-stone-200/80 shadow-boutique">
        <div>
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-rosegold-soft text-rosegold-dark text-xs font-semibold mb-1.5">
            <span>🛡️ ADMIN CONTROL PANEL</span>
          </div>
          <h2 class="text-2xl sm:text-3xl font-bold text-obsidian">ໜ້າຜູ້ດູແລລະບົບ BOLANAN SHOP</h2>
          <p class="text-sm text-muted mt-0.5">ຈັດການສິນຄ້າ ສະຕັອກ ຄຳສັ່ງຊື້ ແລະ ຕິດຕາມຣີວິວຈາກລູກຄ້າແບບ Real-time</p>
        </div>
        <div class="flex items-center gap-2.5">
          <button type="button" onclick="resetDemoData()" class="px-4 py-2.5 rounded-xl bg-champagne hover:bg-stone-200/80 text-charcoal text-xs sm:text-sm font-semibold border border-stone-200 transition-all">
            ຣີເຊັດຂໍ້ມູນຕົວຢ່າງ
          </button>
          <button type="button" onclick="logoutAdmin()" class="px-4 py-2.5 rounded-xl bg-obsidian hover:bg-stone-800 text-white text-xs sm:text-sm font-semibold transition-all">
            ອອກຈາກລະບົບ Admin
          </button>
        </div>
      </div>

      <!-- การ์ดสรุปภาพรวม 4 รายการ -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <div class="bg-ivory rounded-3xl p-5 border border-stone-200/80 shadow-boutique">
          <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-muted">ສິນຄ້າທັງໝົດ</span>
            <span class="w-9 h-9 rounded-xl bg-amber-100 text-gold-dark flex items-center justify-center font-bold">📦</span>
          </div>
          <div id="statTotalProducts" class="text-2xl sm:text-3xl font-bold text-obsidian mt-3">0</div>
          <p class="text-xs text-muted mt-1">ລາຍການໃນລະບົບ</p>
        </div>

        <div class="bg-ivory rounded-3xl p-5 border border-stone-200/80 shadow-boutique">
          <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-muted">ຄຳສັ່ງຊື້ໃໝ່ (ລໍຖ້າຢືນຢັນ)</span>
            <span class="w-9 h-9 rounded-xl bg-rosegold-soft text-rosegold-dark flex items-center justify-center font-bold">🛒</span>
          </div>
          <div id="statPendingOrders" class="text-2xl sm:text-3xl font-bold text-rosegold-dark mt-3">0</div>
          <p id="statTotalOrdersLabel" class="text-xs text-muted mt-1">ຈາກຄຳສັ່ງຊື້ທັງໝົດ 0 ລາຍການ</p>
        </div>

        <div class="bg-ivory rounded-3xl p-5 border border-stone-200/80 shadow-boutique">
          <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-muted">ຍອດຂາຍໂດຍປະມານ</span>
            <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">💰</span>
          </div>
          <div id="statEstimatedSales" class="text-xl sm:text-2xl font-bold text-obsidian mt-3">0 ₭</div>
          <p class="text-xs text-muted mt-1">ບໍ່ລວມລາຍການທີ່ຍົກເລີກ</p>
        </div>

        <div class="bg-ivory rounded-3xl p-5 border border-stone-200/80 shadow-boutique">
          <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-muted">ຣີວິວທັງໝົດ</span>
            <span class="w-9 h-9 rounded-xl bg-yellow-100 text-amber-600 flex items-center justify-center font-bold">⭐</span>
          </div>
          <div id="statTotalReviews" class="text-2xl sm:text-3xl font-bold text-obsidian mt-3">0</div>
          <p class="text-xs text-muted mt-1">ຄະແນນຄວາມພໍໃຈຈາກລູກຄ້າ</p>
        </div>
      </div>

      <!-- แท็บสลับในหน้า Admin: จัดการสินค้า vs รายการคำสั่งซื้อ -->
      <div class="flex items-center gap-2 bg-champagne p-1.5 rounded-2xl border border-stone-200/80 w-fit">
        <button type="button" id="adminTabProducts" onclick="switchAdminTab('products')" class="px-5 py-2.5 rounded-xl text-sm font-semibold bg-obsidian text-white shadow-sm transition-all">
          ຈັດການສິນຄ້າ &amp; ສະຕັອກ
        </button>
        <button type="button" id="adminTabOrders" onclick="switchAdminTab('orders')" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-charcoal hover:text-obsidian transition-all flex items-center gap-2">
          <span>ລາຍການຄຳສັ່ງຊື້</span>
          <span id="adminOrderBadge" class="px-2 py-0.5 rounded-full text-xs font-bold bg-rosegold text-white">0</span>
        </button>
      </div>

      <!-- แท็บจัดการสินค้า -->
      <div id="adminProductsPanel" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- ฟอร์มเพิ่ม / แก้ไขสินค้า (5 คอลัมน์) -->
        <div class="lg:col-span-5 bg-ivory rounded-3xl p-6 border border-stone-200/80 shadow-boutique">
          <div class="flex items-center justify-between mb-4">
            <h3 id="productFormTitle" class="text-lg font-bold text-obsidian">➕ ເພີ່ມສິນຄ້າໃໝ່</h3>
            <button type="button" id="cancelEditBtn" onclick="resetProductForm()" class="hidden text-xs font-semibold text-rosegold-dark hover:underline">
              ຍົກເລີກການແກ້ໄຂ
            </button>
          </div>

          <form id="productForm" onsubmit="handleSaveProduct(event)" class="space-y-4">
            <input type="hidden" id="editingProductId" />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold text-charcoal mb-1.5">ລະຫັດສິນຄ້າ (SKU) *</label>
                <input type="text" id="prodSku" required placeholder="ເຊັ່ນ BLN-007" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-stone-200 focus:border-gold outline-none text-sm" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-charcoal mb-1.5">ຈຳນວນສະຕັອກ *</label>
                <input type="number" id="prodStock" min="0" required placeholder="20" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-stone-200 focus:border-gold outline-none text-sm" />
              </div>
            </div>

            <div>
              <label class="block text-xs font-semibold text-charcoal mb-1.5">ຊື່ສິນຄ້າ *</label>
              <input type="text" id="prodName" required placeholder="ຊື່ສິນຄ້າ..." class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-stone-200 focus:border-gold outline-none text-sm" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold text-charcoal mb-1.5">ໝວດໝູ່ສິນຄ້າ *</label>
                <select id="prodCategory" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-stone-200 focus:border-gold outline-none text-sm">
                  <option value="ສະກິນແຄຣ໌ & ຄວາມງາມ">ສະກິນແຄຣ໌ &amp; ຄວາມງາມ</option>
                  <option value="ແຟຊັນ & ເສື້ອຜ້າ">ແຟຊັນ &amp; ເສື້ອຜ້າ</option>
                  <option value="ເຄື່ອງໃຊ້ທົ່ວໄປ">ເຄື່ອງໃຊ້ທົ່ວໄປ</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-semibold text-charcoal mb-1.5">ລາຄາ (ກີບ LAK) *</label>
                <input type="number" id="prodPriceLak" min="1000" step="500" required placeholder="120000" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-stone-200 focus:border-gold outline-none text-sm" />
              </div>
            </div>

            <div>
              <label class="block text-xs font-semibold text-charcoal mb-1.5">ຕົວເລືອກ / ຂະໜາດ (ຄັ່ນດ້ວຍຈຸດ ,)</label>
              <input type="text" id="prodOptions" placeholder="ເຊັ່ນ: S, M, L ຫຼື 50ml, 100ml" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-stone-200 focus:border-gold outline-none text-sm" />
            </div>

            <div>
              <label class="block text-xs font-semibold text-charcoal mb-1.5">ລາຍລະອຽດສິນຄ້າ *</label>
              <textarea id="prodDesc" rows="3" required placeholder="ອະທິບາຍຄຸນສົມບັດ ວັດສະດຸ ຫຼື ວິທີໃຊ້..." class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-stone-200 focus:border-gold outline-none text-sm"></textarea>
            </div>

            <!-- อัปโหลดรูปภาพจากเครื่อง / URL / เลือกรูปตัวอย่าง -->
            <div class="space-y-2.5 p-3.5 rounded-2xl bg-cream border border-stone-200/80">
              <label class="block text-xs font-semibold text-charcoal">ຮູບພາບສິນຄ້າ (ອັບໂຫຼດຈາກເຄື່ອງ ຫຼື ໃສ່ URL)</label>
              <input type="file" id="prodImageFile" accept="image/*" onchange="handleImageFileUpload(event)" class="block w-full text-xs text-muted file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-obsidian file:text-white hover:file:bg-stone-800 cursor-pointer" />
              <input type="text" id="prodImageUrl" oninput="syncImagePreviewFromUrl()" placeholder="ຫຼື ວາງລິ້ງຮູບພາບ (https://...)" class="w-full px-3 py-2 rounded-xl bg-white border border-stone-200 focus:border-gold outline-none text-xs" />

              <!-- ปุ่มเลือกรูปตัวอย่างสำเร็จรูป -->
              <div>
                <span class="text-[11px] text-muted block mb-1.5">ຫຼື ເລືອກຮູບຕົວຢ່າງສຳເລັດຮູບ:</span>
                <div class="flex flex-wrap gap-1.5">
                  <button type="button" onclick="applySamplePreset('skincare')" class="px-2.5 py-1 rounded-lg bg-white border border-stone-200 text-[11px] hover:border-gold">✨ ສະກິນແຄຣ໌</button>
                  <button type="button" onclick="applySamplePreset('fashion')" class="px-2.5 py-1 rounded-lg bg-white border border-stone-200 text-[11px] hover:border-gold">👗 ແຟຊັນ</button>
                  <button type="button" onclick="applySamplePreset('bag')" class="px-2.5 py-1 rounded-lg bg-white border border-stone-200 text-[11px] hover:border-gold">👜 ກະເປົາ</button>
                  <button type="button" onclick="applySamplePreset('lifestyle')" class="px-2.5 py-1 rounded-lg bg-white border border-stone-200 text-[11px] hover:border-gold">🕯️ ເຄື່ອງໃຊ້</button>
                </div>
              </div>

              <!-- พรีวิวรูปภาพ -->
              <div class="pt-1 flex items-center gap-3">
                <img id="prodImagePreview" src="https://placehold.co/120x120/F3ECE1/8C6226?text=BOLANAN" alt="ພາບຕົວຢ່າງສິນຄ້າ" onerror="this.src='https://placehold.co/120x120/F3ECE1/8C6226?text=BOLANAN'" class="w-16 h-16 rounded-xl object-cover border border-stone-200 bg-white" />
                <span class="text-xs text-muted">ພາບຕົວຢ່າງທີ່ຈະສະແດງໃນໜ້າຮ້ານ</span>
              </div>
            </div>

            <button type="submit" id="submitProductBtn" class="w-full py-3 rounded-2xl bg-gradient-to-r from-gold to-gold-dark text-white font-bold text-sm shadow-goldglow hover:brightness-105 transition-all">
              ບັນທຶກສິນຄ້າລົງໜ້າຮ້ານ
            </button>
          </form>
        </div>

        <!-- ตารางจัดการสินค้า (7 คอลัมน์) -->
        <div class="lg:col-span-7 bg-ivory rounded-3xl p-6 border border-stone-200/80 shadow-boutique">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-obsidian">📋 ຕາຕະລາງຈັດການສິນຄ້າທັງໝົດ</h3>
            <span id="adminProdCountBadge" class="text-xs font-semibold px-3 py-1 rounded-full bg-champagne text-charcoal">0 ລາຍການ</span>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-stone-200 text-xs text-muted uppercase">
                  <th class="py-3 pr-3">ສິນຄ້າ</th>
                  <th class="py-3 px-3">ໝວດໝູ່</th>
                  <th class="py-3 px-3">ລາຄາ</th>
                  <th class="py-3 px-3">ສະຕັອກ</th>
                  <th class="py-3 pl-3 text-right">ຈັດການ</th>
                </tr>
              </thead>
              <tbody id="adminProductsTableBody" class="divide-y divide-stone-100 text-sm"></tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- แท็บรายการคำสั่งซื้อจากลูกค้า -->
      <div id="adminOrdersPanel" class="hidden bg-ivory rounded-3xl p-6 border border-stone-200/80 shadow-boutique">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
          <div>
            <h3 class="text-lg font-bold text-obsidian">🧾 ລາຍການຄຳສັ່ງຊື້ຈາກລູກຄ້າ</h3>
            <p class="text-xs text-muted">ກວດສອບຂໍ້ມູນຜູ້ສັ່ງຊື້ ລາຍການສິນຄ້າ ແລະ ອັບເດດສະຖານະການຈັດສົ່ງ</p>
          </div>
        </div>

        <div id="adminOrdersList" class="space-y-4"></div>
      </div>
    </section>
  </main>

  <!-- =====================================================================
       ส่วนที่ 4: ສ່ວນທ້າຍເວັບໄຊ (FOOTER)
  ====================================================================== -->
  <footer class="bg-obsidian text-stone-200 border-t border-gold/30 mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 pb-10 border-b border-stone-800">
        <!-- ข้อมูลแบรนด์และการติดต่อ BOLANAN SHOP (5 คอลัมน์) -->
        <div class="lg:col-span-5 space-y-4">
          <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-gold to-rosegold flex items-center justify-center text-white font-bold text-lg shadow-goldglow">
              B
            </div>
            <div>
              <h2 class="text-xl font-bold text-white tracking-wide">BOLANAN SHOP</h2>
              <p class="text-xs text-gold-light">ຄຸນນະພາບທີ່ທ່ານໄວ້ວາງໃຈ • ບໍລິການດ້ວຍໃຈ</p>
            </div>
          </div>

          <p class="text-sm text-stone-300 leading-relaxed">
            ຮ້ານຄ້າອອນໄລນ໌ <strong>BOLANAN SHOP</strong> ຈຳໜ່າຍສະກິນແຄຣ໌ ເຄື່ອງສຳອາງ ແຟຊັນ ເສື້ອຜ້າ ແລະ ເຄື່ອງໃຊ້ຄຸນນະພາບດີ ພ້ອມໃຫ້ຄຳປຶກສາ ແລະ ຈັດສົ່ງທົ່ວປະເທດ.
          </p>

          <!-- ช่องทางติดต่อชัดเจน พร้อมปุ่มก๊อปปี้ -->
          <div class="space-y-2.5 pt-1">
            <div class="flex flex-wrap items-center justify-between gap-2 p-3 rounded-2xl bg-white/5 border border-white/10">
              <div class="flex items-center gap-2.5 text-sm">
                <span class="text-lg">📘</span>
                <div>
                  <span class="text-xs text-stone-400 block">Facebook</span>
                  <span class="font-bold text-white">BOLANAN</span>
                </div>
              </div>
              <button type="button" onclick="copyContactText('BOLANAN', 'ກັອບປີ້ຊື່ Facebook: BOLANAN ແລ້ວ')" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold text-gold-light transition-all">
                ກັອບປີ້
              </button>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 p-3 rounded-2xl bg-white/5 border border-white/10">
              <div class="flex items-center gap-2.5 text-sm">
                <span class="text-lg">📞</span>
                <div>
                  <span class="text-xs text-stone-400 block">ໂທລະສັບ / WhatsApp</span>
                  <a href="tel:+8562059526808" class="font-bold text-white hover:text-gold-light transition-colors">+856 2059526808</a>
                </div>
              </div>
              <button type="button" onclick="copyContactText('+856 2059526808', 'ກັອບປີ້ເບີໂທ +856 2059526808 ແລ້ວ')" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold text-gold-light transition-all">
                ກັອບປີ້ເບີ
              </button>
            </div>
          </div>
        </div>

        <!-- เงื่อนไขการให้บริการและการสั่งซื้อที่เหมาะสม (7 คอลัมน์) -->
        <div class="lg:col-span-7 bg-white/5 rounded-3xl p-6 border border-white/10">
          <h3 class="text-base sm:text-lg font-bold text-gold-light mb-4 flex items-center gap-2">
            <span>📜</span>
            <span>ເງື່ອນໄຂການໃຫ້ບໍລິການ ແລະ ການສັ່ງຊື້ (BOLANAN SHOP)</span>
          </h3>

          <ul class="space-y-3 text-xs sm:text-sm text-stone-300 leading-relaxed">
            <li class="flex items-start gap-2.5">
              <span class="text-gold-light font-bold mt-0.5">1.</span>
              <span><strong class="text-white">ການຢືນຢັນຄຳສັ່ງຊື້ ແລະ ການຊຳລະເງິນ:</strong> ຫຼັງຈາກກົດສັ່ງຊື້ໃນລະບົບແລ້ວ ທີມງານຮ້ານຈະຕິດຕໍ່ກັບຜ່ານຊ່ອງທາງຕິດຕໍ່ເພື່ອຢືນຢັນສະຕັອກສິນຄ້າ ລາຍລະອຽດການຊຳລະເງິນ ແລະ ຄ່າຈັດສົ່ງກ່ອນຈັດສົ່ງທຸກຄັ້ງ.</span>
            </li>
            <li class="flex items-start gap-2.5">
              <span class="text-gold-light font-bold mt-0.5">2.</span>
              <span><strong class="text-white">ການກວດສອບຂະໜາດ ແລະ ລາຍລະອຽດສິນຄ້າ:</strong> ກະລຸນາກວດສອບຂະໜາດ (Size) ສີ ປະລິມານ ແລະ ຄຸນສົມບັດຂອງສິນຄ້າໃຫ້ລະອຽດກ່ອນຢືນຢັນການສັ່ງຊື້ ຫຼື ສອບຖາມເພີ່ມເຕີມກັບທາງຮ້ານໄດ້ກ່ອນຕັດສິນໃຈ.</span>
            </li>
            <li class="flex items-start gap-2.5">
              <span class="text-gold-light font-bold mt-0.5">3.</span>
              <span><strong class="text-white">ການຈັດສົ່ງ ແລະ ການຮັບປະກັນ / ປ່ຽນສິນຄ້າ:</strong> ທາງຮ້ານຍິນດີຮັບຜິດຊອບປ່ຽນສິນຄ້າ ຫຼື ແກ້ໄຂ ໃນກໍລະນີສົ່ງຜິດລາຍການ ຫຼື ສິນຄ້າເສຍຫາຍຈາກການຜະລິດ/ຂົນສົ່ງ ພາຍໃນ 3 ມື້ຫຼັງໄດ້ຮັບສິນຄ້າ <strong>ໂດຍຕ້ອງມີຄລິບວິດີໂອຕອນເປີດກ່ອງພັດສະດຸແບບຕໍ່ເນື່ອງ (ບໍ່ຕັດຕໍ່) ເປັນຫຼັກຖານ</strong>.</span>
            </li>
            <li class="flex items-start gap-2.5">
              <span class="text-gold-light font-bold mt-0.5">4.</span>
              <span><strong class="text-white">ການຮັກສາຄວາມປອດໄພຂອງຂໍ້ມູນສ່ວນຕົວ:</strong> ຂໍ້ມູນຊື່ ເບີໂທລະສັບ ແລະ ທີ່ຢູ່ຈັດສົ່ງຂອງລູກຄ້າ ຈະຖືກນຳໃຊ້ເພື່ອການຈັດສົ່ງສິນຄ້າ ແລະ ການຕິດຕໍ່ປະສານງານກ່ຽວກັບຄຳສັ່ງຊື້ຂອງທ່ານເທົ່ານັ້ນ.</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-stone-400">
        <p>© <span id="footerYear">2026</span> <strong>BOLANAN SHOP</strong>. ສະຫງວນລິຂະສິດທັງໝົດ.</p>
        <p>Facebook: <strong class="text-stone-200">BOLANAN</strong> • ໂທ / WhatsApp: <strong class="text-stone-200">+856 2059526808</strong></p>
      </div>
    </div>
  </footer>

  <!-- =====================================================================
       MODAL 1: ລາຍລະອຽດສິນຄ້າ ແລະ ຣີວິວ (PRODUCT DETAIL & REVIEWS)
  ====================================================================== -->
  <div id="productDetailModal" class="hidden fixed inset-0 z-50 bg-obsidian/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-ivory rounded-3xl max-w-4xl w-full border border-stone-200 shadow-2xl overflow-hidden my-auto fade-in max-h-[92vh] flex flex-col">
      <!-- หัว Modal -->
      <div class="flex items-center justify-between px-6 py-4 border-b border-stone-200/80 bg-cream">
        <div class="flex items-center gap-2">
          <span id="modalSkuBadge" class="text-xs font-bold px-2.5 py-1 rounded-lg bg-obsidian text-white">SKU</span>
          <span id="modalCategoryBadge" class="text-xs font-semibold px-2.5 py-1 rounded-full bg-rosegold-soft text-rosegold-dark">ໝວດໝູ່</span>
        </div>
        <button type="button" onclick="closeProductModal()" class="w-9 h-9 rounded-xl bg-white hover:bg-stone-100 border border-stone-200 flex items-center justify-center text-charcoal font-bold">
          ✕
        </button>
      </div>

      <!-- เนื้อหา Modal -->
      <div id="productDetailBody" class="p-6 overflow-y-auto space-y-6"></div>
    </div>
  </div>

  <!-- =====================================================================
       MODAL 2: ເຂົ້າສູ່ລະບົບຜູ້ດູແລລະບົບ (ADMIN PIN MODAL)
  ====================================================================== -->
  <div id="adminPinModal" class="hidden fixed inset-0 z-50 bg-obsidian/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-ivory rounded-3xl max-w-md w-full p-6 sm:p-7 border border-stone-200 shadow-2xl fade-in">
      <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2.5">
          <div class="w-10 h-10 rounded-2xl bg-rosegold-soft text-rosegold-dark flex items-center justify-center text-lg font-bold">🔐</div>
          <div>
            <h3 class="text-lg font-bold text-obsidian">ເຂົ້າສູ່ລະບົບຜູ້ດູແລລະບົບ</h3>
            <p class="text-xs text-muted">BOLANAN SHOP Admin Dashboard</p>
          </div>
        </div>
        <button type="button" onclick="closeAdminPinModal()" class="w-8 h-8 rounded-xl bg-champagne hover:bg-stone-200 text-charcoal text-sm font-bold">✕</button>
      </div>

      <!-- คำแนะนำรหัส PIN ชัดเจน -->
      <div class="p-3.5 rounded-2xl bg-amber-50 border border-gold/40 text-xs text-charcoal mb-4">
        💡 <strong>ຄຳແນະນຳສຳລັບທົດລອງໃຊ້ງານ:</strong> ລະຫັດ PIN ເລີ່ມຕົ້ນແມ່ນ <strong class="text-gold-dark text-sm">1234</strong> ຫຼື ກົດປຸ່ມ "ເຂົ້າໃຊ້ໄວ (1234)" ດ້ານລຸ່ມໄດ້ທັນທີ.
      </div>

      <form onsubmit="verifyAdminPin(event)" class="space-y-4">
        <div>
          <label class="block text-xs font-semibold text-charcoal mb-1.5">ປ້ອນລະຫັດ PIN (4 ຕົວເລກ)</label>
          <input
            type="password"
            id="adminPinInput"
            maxlength="8"
            placeholder="ປ້ອນລະຫັດ PIN ເຊັ່ນ 1234"
            class="w-full px-4 py-3 rounded-2xl bg-cream border border-stone-200 focus:border-gold focus:ring-2 focus:ring-gold/20 outline-none text-center text-lg tracking-widest font-bold"
          />
          <p id="adminPinError" class="hidden text-xs text-red-600 font-medium mt-1.5">ລະຫັດ PIN ບໍ່ຖືກຕ້ອງ ກະລຸນາລອງໃໝ່ (ລະຫັດແມ່ນ 1234)</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
          <button type="button" onclick="quickLoginAdmin()" class="py-3 px-4 rounded-2xl bg-champagne hover:bg-stone-200/80 text-obsidian font-bold text-xs sm:text-sm border border-stone-200 transition-all">
            ⚡ ເຂົ້າໃຊ້ໄວ (1234)
          </button>
          <button type="submit" class="py-3 px-4 rounded-2xl bg-gradient-to-r from-gold to-gold-dark text-white font-bold text-xs sm:text-sm shadow-goldglow hover:brightness-105 transition-all">
            ຢືນຢັນລະຫັດ
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- =====================================================================
       DRAWER: ກະຕ່າສິນຄ້າ ແລະ ຟອມສັ່ງຊື້ (CART DRAWER & CHECKOUT)
  ====================================================================== -->
  <div id="cartDrawerOverlay" onclick="closeCartDrawer()" class="hidden fixed inset-0 z-50 bg-obsidian/55 backdrop-blur-xs transition-opacity"></div>
  <aside id="cartDrawer" class="hidden fixed top-0 right-0 z-[60] h-full w-full max-w-md bg-ivory border-l border-stone-200 shadow-2xl flex flex-col fade-in">
    <!-- หัวตะกร้า -->
    <div class="flex items-center justify-between px-5 py-4 border-b border-stone-200/80 bg-cream">
      <div class="flex items-center gap-2.5">
        <span class="text-xl">🛍️</span>
        <div>
          <h3 class="text-base font-bold text-obsidian">ກະຕ່າສິນຄ້າຂອງທ່ານ</h3>
          <p id="cartItemCountText" class="text-xs text-muted">0 ລາຍການ</p>
        </div>
      </div>
      <button type="button" onclick="closeCartDrawer()" class="w-9 h-9 rounded-xl bg-white hover:bg-stone-100 border border-stone-200 flex items-center justify-center text-charcoal font-bold">
        ✕
      </button>
    </div>

    <!-- รายการสินค้าในตะกร้าและฟอร์มสั่งซื้อ -->
    <div class="flex-1 overflow-y-auto p-5 space-y-6">
      <div id="cartItemsList" class="space-y-3"></div>

      <!-- ฟอร์มกรอกข้อมูลสั่งซื้อ (Checkout) -->
      <form id="checkoutForm" onsubmit="handleCheckoutSubmit(event)" class="hidden pt-4 border-t border-stone-200 space-y-3.5">
        <h4 class="text-sm font-bold text-obsidian flex items-center gap-1.5">
          <span>📦</span>
          <span>ຂໍ້ມູນສຳລັບການຈັດສົ່ງ</span>
        </h4>

        <div>
          <label class="block text-xs font-semibold text-charcoal mb-1">ຊື່ ແລະ ນາມສະກຸນ *</label>
          <input type="text" id="custName" required placeholder="ປ້ອນຊື່ຂອງທ່ານ" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-stone-200 focus:border-gold outline-none text-sm" />
        </div>

        <div>
          <label class="block text-xs font-semibold text-charcoal mb-1">ເບີໂທລະສັບ / WhatsApp *</label>
          <input type="tel" id="custPhone" required placeholder="ເຊັ່ນ +856 20 xxxxxxxx" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-stone-200 focus:border-gold outline-none text-sm" />
        </div>

        <div>
          <label class="block text-xs font-semibold text-charcoal mb-1">ທີ່ຢູ່ຈັດສົ່ງ (ແຂວງ / ເມືອງ / ບ້ານ / ຈຸດສັງເກດ) *</label>
          <textarea id="custAddress" rows="2" required placeholder="ປ້ອນທີ່ຢູ່ຈັດສົ່ງໃຫ້ຄົບຖ້ວນ..." class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-stone-200 focus:border-gold outline-none text-sm"></textarea>
        </div>

        <div>
          <label class="block text-xs font-semibold text-charcoal mb-1">ໝາຍເຫດເພີ່ມເຕີມ (ຖ້າມີ)</label>
          <input type="text" id="custNote" placeholder="ເຊັ່ນ: ໂທກ່ອນເຂົ້າສົ່ງ, ຝາກໄວ້ໜ້າບ້ານ" class="w-full px-3.5 py-2.5 rounded-xl bg-cream border border-stone-200 focus:border-gold outline-none text-sm" />
        </div>

        <div class="p-3.5 rounded-2xl bg-champagne border border-stone-200/80 flex items-center justify-between">
          <span class="text-sm font-semibold text-charcoal">ຍອດລວມທັງໝົດ:</span>
          <span id="cartTotalDisplay" class="text-lg font-bold text-gold-dark">0 ₭</span>
        </div>

        <button type="submit" class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-obsidian to-stone-800 hover:from-stone-800 hover:to-obsidian text-white font-bold text-sm shadow-boutique transition-all">
          ✓ ຢືນຢັນຄຳສັ່ງຊື້
        </button>
      </form>
    </div>
  </aside>

  <!-- =====================================================================
       JAVASCRIPT LOGIC: REAL-TIME LOCALSTORAGE & STOREFRONT / ADMIN
  ====================================================================== -->
  <script>
    // คีย์สำหรับเก็บข้อมูลใน localStorage
    const STORAGE_KEYS = {
      PRODUCTS: 'bolanan_shop_products_v1',
      ORDERS: 'bolanan_shop_orders_v1',
      CART: 'bolanan_shop_cart_v1',
      CURRENCY: 'bolanan_shop_currency_v1'
    };

    const ADMIN_PIN = '1234';

    // อัตราแลกเปลี่ยนโดยประมาณเทียบกับกีบ (LAK)
    const EXCHANGE_RATES = {
      LAK: { rate: 1, symbol: '₭', code: 'LAK', decimals: 0 },
      THB: { rate: 620, symbol: '฿', code: 'THB', decimals: 0 },
      USD: { rate: 21500, symbol: '$', code: 'USD', decimals: 2 }
    };

    // รูปภาพตัวอย่างสำเร็จรูปสำหรับหน้าแอดมิน
    const SAMPLE_PRESETS = {
      skincare: {
        url: 'https://placehold.co/600x600/F7ECE9/9A584B?text=BOLANAN+Skincare',
        label: 'ສະກິນແຄຣ໌'
      },
      fashion: {
        url: 'https://placehold.co/600x600/F3ECE1/8C6226?text=BOLANAN+Fashion',
        label: 'ແຟຊັນ'
      },
      bag: {
        url: 'https://placehold.co/600x600/EDE4D3/44403C?text=BOLANAN+Bag',
        label: 'ກະເປົາ'
      },
      lifestyle: {
        url: 'https://placehold.co/600x600/FAF0E6/9A584B?text=BOLANAN+Lifestyle',
        label: 'ເຄື່ອງໃຊ້'
      }
    };

    // ข้อมูลสินค้าเริ่มต้น 6 รายการ (Seed Data)
    const SEED_PRODUCTS = [
      {
        id: 'prod-1',
        sku: 'BLN-001',
        name: 'ເຊລັມບຳລຸງຜິວໜ້າ Gold Peptide Serum 50ml',
        category: 'ສະກິນແຄຣ໌ & ຄວາມງາມ',
        priceLak: 165000,
        stock: 25,
        options: ['50ml', '100ml'],
        image: 'https://placehold.co/600x600/F7ECE9/9A584B?text=Gold+Peptide+Serum',
        description: 'ເຊລັມເຂັ້ມຂຸ້ນຊ່ວຍເຕີມຄວາມຊຸ່ມຊື່ນ ຟື້ນຟູຜິວໃຫ້ເບິ່ງກະຈ່າງໃສ ອ່ອນໂຍນ ໃຊ້ໄດ້ທຸກສະພາບຜິວ ທັງເຊົ້າ ແລະ ກ່ອນນອນ.',
        reviews: [
          { id: 'rev-101', author: 'ນ້ອງມິນຕາ', rating: 5, comment: 'ໃຊ້ແລ້ວຜິວນຸ່ມຟູຂຶ້ນຫຼາຍ ຊຶມໄວບໍ່ໜຽວໜ້າ ຄຸ້ມລາຄາສຸດໆ!', date: '2026-11-20' },
          { id: 'rev-102', author: 'ອ້າຍຕີ້', rating: 5, comment: 'ສົ່ງໄວ ແພັກເກັດສວຍງາມ ແຟນມັກຫຼາຍครับ.', date: '2026-11-28' }
        ]
      },
      {
        id: 'prod-2',
        sku: 'BLN-002',
        name: 'ສະບູກ້ອນທຳມະຊາດ Rose & Honey Bright Soap',
        category: 'ສະກິນແຄຣ໌ & ຄວາມງາມ',
        priceLak: 45000,
        stock: 40,
        options: ['ກ້ອນ 100g', 'ຊຸດ 3 ກ້ອນ'],
        image: 'https://placehold.co/600x600/FCEEF0/9A584B?text=Rose+Honey+Soap',
        description: 'ສະບູສູດກຸຫຼາບ ແລະ ນ້ຳເຜິ້ງທຳມະຊາດ ຊ່ວຍທຳຄວາມສະອາດຜິວຢ່າງລ້ຳເລິກ ກິ່ນຫອມລະມຸນ ບໍ່ເຮັດໃຫ້ຜິວແຫ້ງຕຶງ.',
        reviews: [
          { id: 'rev-103', author: 'ແພວພອຍ', rating: 5, comment: 'ຫອມກຸຫຼາບອ່ອນໆ ລ້າງແລ້ວຜິວບໍ່ແຫ້ງເລີຍ ຊື້ຊ້ຳແນ່ນອນ.', date: '2026-12-01' }
        ]
      },
      {
        id: 'prod-3',
        sku: 'BLN-003',
        name: 'ຊຸດເດຣສແຟຊັນ Silk Satin Midi Dress',
        category: 'ແຟຊັນ & ເສື້ອຜ້າ',
        priceLak: 240000,
        stock: 14,
        options: ['S', 'M', 'L'],
        image: 'https://placehold.co/600x600/F3ECE1/8C6226?text=Silk+Midi+Dress',
        description: 'ຊຸດເດຣສຜ້າຊາຕິນເນື້ອລຽບ ພິ້ວງາມ ຄັດຕິ້ງປານີດ ໃສ່ອອກງານ ຫຼື ຖ່າຍຮູບຄາເຟ່ກໍດູສວຍຫຼູຫລາ.',
        reviews: [
          { id: 'rev-104', author: 'ນິດາ', rating: 5, comment: 'ຜ້າດີຫຼາຍ ບໍ່ຄັນ ຊົງສວຍຕາມປົກ ໃສ່ແລ້ວປອດໄພໝັ້ນໃຈ.', date: '2026-11-25' }
        ]
      },
      {
        id: 'prod-4',
        sku: 'BLN-004',
        name: 'ເສື້ອຄຸມຄາດິແກນ Cream Knit Cardigan',
        category: 'ແຟຊັນ & ເສື້ອຜ້າ',
        priceLak: 185000,
        stock: 18,
        options: ['Free Size', 'Oversize'],
        image: 'https://placehold.co/600x600/EFE6D5/57534E?text=Knit+Cardigan',
        description: 'ເສື້ອຄຸມຜ້າຖັກສີຄີມອ່ອນ ນຸ່ມສະບາຍ ກັນແດດ ຫຼື ໃສ່ໃນຫ້ອງແອໄດ້ດີ ຈັບຄູ່ກັບກາງເກງ ຫຼື ກະໂປ່ງກໍເຂົ້າກັນ.',
        reviews: [
          { id: 'rev-105', author: 'ສຸດາ', rating: 4, comment: 'ຜ້ານຸ່ມ ອຸ່ນກຳລັງດີ ສີຄີມຜູ້ດີຫຼາຍຄ່າ.', date: '2026-12-02' }
        ]
      },
      {
        id: 'prod-5',
        sku: 'BLN-005',
        name: 'ກະເປົາສະພາຍຂ້າງ BOLANAN Classic Tote Bag',
        category: 'ເຄື່ອງໃຊ້ທົ່ວໄປ',
        priceLak: 210000,
        stock: 12,
        options: ['ສີຄີມ', 'ສີນ້ຳຕານຄາຣາເມລ', 'ສີດຳ'],
        image: 'https://placehold.co/600x600/E6D5B8/44403C?text=Classic+Tote+Bag',
        description: 'ກະເປົາສະພາຍຂ້າງຊົງສວຍ ຈຸຂອງໄດ້ຫຼາຍ ໃສ່ກະເປົາເງິນ ໂທລະສັບ ແລະ ເຄື່ອງສຳອາງໄດ້ຄົບ ທົນທານໃຊ້ໄດ້ທຸກມື້.',
        reviews: [
          { id: 'rev-106', author: 'ຈິນດາ', rating: 5, comment: 'ຈຸຂອງໄດ້ເຢอะຫຼາຍ ສາຍແຂງແຮງ ຮູບຊົງສວຍກວ່າທີ່ຄິດ.', date: '2026-11-30' }
        ]
      },
      {
        id: 'prod-6',
        sku: 'BLN-006',
        name: 'ຊຸດແປງແຕ່ງໜ້າ & ກະຈົກພົກພາ Beauty Set',
        category: 'ເຄື່ອງໃຊ້ທົ່ວໄປ',
        priceLak: 135000,
        stock: 22,
        options: ['ຊຸດ 7 ຊິ້ນ', 'ຊຸດ 10 ຊິ້ນ'],
        image: 'https://placehold.co/600x600/F7ECE9/8C6226?text=Beauty+Brush+Set',
        description: 'ຊຸດອຸປະກອນຄວາມງາມຂົນແປງນຸ່ມລະອຽດ ບໍ່ບາດຜິວ ມາພ້ອມກະເປົາເກັບເປັນລະບຽບ ພົກພາສະດວກທຸກການເດີນທາງ.',
        reviews: [
          { id: 'rev-107', author: 'ລີລາ', rating: 5, comment: 'ຂົນແປງນຸ່ມຫຼາຍ ປັດແປ້ງ ປັດແກ້ມໄດ້ລຽບນຽນດີ.', date: '2026-12-03' }
        ]
      }
    ];

    // คำสั่งซื้อตัวอย่างเริ่มต้น
    const SEED_ORDERS = [
      {
        id: 'ORD-202612-001',
        createdAt: '2026-12-05 14:20',
        customerName: 'ນາງ ວິໄລພອນ',
        phone: '+856 20 55112233',
        address: 'ບ້ານໂພນໄຊ, ເມືອງໄຊເສດຖາ, ນະຄອນຫຼວງວຽງຈັນ',
        note: 'ໂທກ່ອນເຂົ້າສົ່ງເດີ້',
        status: 'ລໍຖ້າຢືນຢັນ',
        totalLak: 210000,
        items: [
          { productId: 'prod-1', sku: 'BLN-001', name: 'ເຊລັມບຳລຸງຜິວໜ້າ Gold Peptide Serum 50ml', option: '50ml', priceLak: 165000, qty: 1 },
          { productId: 'prod-2', sku: 'BLN-002', name: 'ສະບູກ້ອນທຳມະຊາດ Rose & Honey Bright Soap', option: 'ກ້ອນ 100g', priceLak: 45000, qty: 1 }
        ]
      }
    ];

    // สถานะแอปพลิเคชันในหน่วยความจำ
    let state = {
      products: [],
      orders: [],
      cart: [],
      currency: 'LAK',
      selectedCategory: 'ALL',
      isAdminAuthenticated: false,
      activeAdminTab: 'products',
      activeModalProductId: null
    };

    // =====================================================================
    // ฟังก์ชันโหลดและบันทึกลง localStorage แบบปลอดภัย (try/catch)
    // =====================================================================
    function loadFromStorage() {
      try {
        const rawProducts = localStorage.getItem(STORAGE_KEYS.PRODUCTS);
        const rawOrders = localStorage.getItem(STORAGE_KEYS.ORDERS);
        const rawCart = localStorage.getItem(STORAGE_KEYS.CART);
        const rawCurr = localStorage.getItem(STORAGE_KEYS.CURRENCY);

        state.products = rawProducts ? JSON.parse(rawProducts) : JSON.parse(JSON.stringify(SEED_PRODUCTS));
        state.orders = rawOrders ? JSON.parse(rawOrders) : JSON.parse(JSON.stringify(SEED_ORDERS));
        state.cart = rawCart ? JSON.parse(rawCart) : [];
        state.currency = rawCurr && EXCHANGE_RATES[rawCurr] ? rawCurr : 'LAK';

        if (!rawProducts) saveProducts();
        if (!rawOrders) saveOrders();
      } catch (err) {
        console.error('Error loading from localStorage:', err);
        state.products = JSON.parse(JSON.stringify(SEED_PRODUCTS));
        state.orders = JSON.parse(JSON.stringify(SEED_ORDERS));
        state.cart = [];
        state.currency = 'LAK';
      }
    }

    function saveProducts() {
      try {
        localStorage.setItem(STORAGE_KEYS.PRODUCTS, JSON.stringify(state.products));
      } catch (err) {
        console.error('Error saving products:', err);
        showToast('ບໍ່ສາມາດບັນທຶກຮູບພາບຂະໜາດໃຫຍ່ເກີນໄປໄດ້ ລອງເລືອກຮູບນ້ອຍລົງ', 'error');
      }
    }

    function saveOrders() {
      try {
        localStorage.setItem(STORAGE_KEYS.ORDERS, JSON.stringify(state.orders));
      } catch (err) {
        console.error('Error saving orders:', err);
      }
    }

    function saveCart() {
      try {
        localStorage.setItem(STORAGE_KEYS.CART, JSON.stringify(state.cart));
      } catch (err) {
        console.error('Error saving cart:', err);
      }
    }

    // ฟัง event storage เพื่อซิงก์ข้อมูล Real-time หากเปิดหลายแท็บ
    window.addEventListener('storage', (event) => {
      if (event.key === STORAGE_KEYS.PRODUCTS || event.key === STORAGE_KEYS.ORDERS || event.key === STORAGE_KEYS.CART) {
        loadFromStorage();
        renderAll();
      }
    });

    // =====================================================================
    // ฟังก์ชันช่วยจัดรูปแบบเงินและข้อความ
    // =====================================================================
    function formatPrice(amountLak) {
      const cfg = EXCHANGE_RATES[state.currency] || EXCHANGE_RATES.LAK;
      const converted = Number(amountLak || 0) / cfg.rate;
      const formattedNumber = converted.toLocaleString('en-US', {
        minimumFractionDigits: cfg.decimals,
        maximumFractionDigits: cfg.decimals
      });
      if (state.currency === 'LAK') return `${formattedNumber} ₭`;
      if (state.currency === 'THB') return `${formattedNumber} ฿`;
      return `$${formattedNumber}`;
    }

    function escapeHtml(str) {
      return String(str || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    function showToast(message, type = 'success') {
      const container = document.getElementById('toastContainer');
      if (!container) return;
      const toast = document.createElement('div');
      const bgClass = type === 'error'
        ? 'bg-red-600 text-white'
        : type === 'info'
          ? 'bg-obsidian text-white border border-gold/40'
          : 'bg-emerald-700 text-white';

      toast.className = `pointer-events-auto px-4 py-3 rounded-2xl shadow-xl text-xs sm:text-sm font-semibold flex items-center gap-2.5 fade-in ${bgClass}`;
      toast.innerHTML = `
        <span>${type === 'error' ? '⚠️' : type === 'info' ? '✨' : '✓'}</span>
        <span>${escapeHtml(message)}</span>
      `;
      container.appendChild(toast);

      setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-6px)';
        toast.style.transition = 'all 0.25s ease';
        setTimeout(() => toast.remove(), 260);
      }, 3000);
    }

    function copyContactText(text, successMsg) {
      try {
        const tempInput = document.createElement('input');
        tempInput.value = text;
        document.body.appendChild(tempInput);
        tempInput.select();
        document.execCommand('copy');
        document.body.removeChild(tempInput);
        showToast(successMsg || `ກັອບປີ້ "${text}" ແລ້ວ`);
      } catch (err) {
        showToast('ບໍ່ສາມາດກັອບປີ້ໄດ້', 'error');
      }
    }

    // =====================================================================
    // การเปลี่ยนสกุลเงินและการสลับหน้าผู้ใช้ / แอดมิน
    // =====================================================================
    function setCurrency(curr) {
      if (!EXCHANGE_RATES[curr]) return;
      state.currency = curr;
      try {
        localStorage.setItem(STORAGE_KEYS.CURRENCY, curr);
      } catch (e) {}
      updateCurrencyButtons();
      renderStorefront();
      renderCartDrawer();
      if (state.isAdminAuthenticated) {
        renderAdminDashboard();
      }
      if (state.activeModalProductId) {
        openProductModal(state.activeModalProductId);
      }
    }

    function updateCurrencyButtons() {
      ['LAK', 'THB', 'USD'].forEach((c) => {
        const active = state.currency === c;
        const dBtn = document.getElementById(`curr-${c}`);
        const mBtn = document.getElementById(`m-curr-${c}`);
        [dBtn, mBtn].forEach((btn) => {
          if (!btn) return;
          if (active) {
            btn.className = btn.className.replace('text-charcoal hover:text-obsidian', '');
            btn.classList.add('bg-obsidian', 'text-white', 'shadow-xs');
          } else {
            btn.classList.remove('bg-obsidian', 'text-white', 'shadow-xs');
            btn.classList.add('text-charcoal');
          }
        });
      });
    }

    function switchView(viewName) {
      const custView = document.getElementById('customerView');
      const adminView = document.getElementById('adminView');
      const navCustBtn = document.getElementById('navCustomerBtn');
      const navAdminBtn = document.getElementById('navAdminBtn');

      if (viewName === 'admin') {
        custView.classList.add('hidden');
        adminView.classList.remove('hidden');

        navAdminBtn.className = 'flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 bg-obsidian text-white shadow-sm';
        navCustBtn.className = 'flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 text-charcoal hover:text-obsidian';
        renderAdminDashboard();
      } else {
        adminView.classList.add('hidden');
        custView.classList.remove('hidden');

        navCustBtn.className = 'flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 bg-obsidian text-white shadow-sm';
        navAdminBtn.className = 'flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 text-charcoal hover:text-obsidian';
        renderStorefront();
      }
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function handleAdminNavClick() {
      if (state.isAdminAuthenticated) {
        switchView('admin');
      } else {
        openAdminPinModal();
      }
    }

    function openAdminPinModal() {
      const modal = document.getElementById('adminPinModal');
      const input = document.getElementById('adminPinInput');
      const err = document.getElementById('adminPinError');
      err.classList.add('hidden');
      input.value = '';
      modal.classList.remove('hidden');
      setTimeout(() => input.focus(), 50);
    }

    function closeAdminPinModal() {
      document.getElementById('adminPinModal').classList.add('hidden');
    }

    function verifyAdminPin(event) {
      event.preventDefault();
      const val = document.getElementById('adminPinInput').value.trim();
      const err = document.getElementById('adminPinError');
      if (val === ADMIN_PIN) {
        state.isAdminAuthenticated = true;
        closeAdminPinModal();
        switchView('admin');
        showToast('ຍິນດີຕ້ອນຮັບສູ່ໜ້າຜູ້ດູແລລະບົບ BOLANAN SHOP');
      } else {
        err.classList.remove('hidden');
      }
    }

    function quickLoginAdmin() {
      state.isAdminAuthenticated = true;
      closeAdminPinModal();
      switchView('admin');
      showToast('ເຂົ້າໃຊ້ງານໜ້າ Admin (PIN: 1234) ສຳເລັດ');
    }

    function logoutAdmin() {
      state.isAdminAuthenticated = false;
      switchView('customer');
      showToast('ອອກຈາກລະບົບ Admin ແລ້ວ', 'info');
    }

    // =====================================================================
    // ส่วนหน้าผู้ใช้ (CUSTOMER STOREFRONT)
    // =====================================================================
    function selectCategory(category) {
      state.selectedCategory = category;
      document.querySelectorAll('.cat-btn').forEach((btn) => {
        const isSelected = btn.getAttribute('data-category') === category;
        if (isSelected) {
          btn.className = 'cat-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all bg-obsidian text-white shadow-sm';
        } else {
          btn.className = 'cat-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all bg-champagne text-charcoal hover:bg-stone-200/80';
        }
      });
      renderStorefront();
    }

    function resetFilters() {
      state.selectedCategory = 'ALL';
      const searchInput = document.getElementById('searchInput');
      if (searchInput) searchInput.value = '';
      selectCategory('ALL');
    }

    function getAverageRating(reviews) {
      if (!Array.isArray(reviews) || reviews.length === 0) return null;
      const sum = reviews.reduce((acc, r) => acc + Number(r.rating || 5), 0);
      return (sum / reviews.length).toFixed(1);
    }

    function renderStorefront() {
      const grid = document.getElementById('productGrid');
      const emptyState = document.getElementById('emptyProductsState');
      const countLabel = document.getElementById('productCountLabel');
      const query = (document.getElementById('searchInput')?.value || '').trim().toLowerCase();

      const filtered = state.products.filter((prod) => {
        const matchCat = state.selectedCategory === 'ALL' || prod.category === state.selectedCategory;
        const matchQuery = !query ||
          String(prod.name).toLowerCase().includes(query) ||
          String(prod.sku).toLowerCase().includes(query) ||
          String(prod.category).toLowerCase().includes(query);
        return matchCat && matchQuery;
      });

      if (countLabel) {
        countLabel.textContent = `ສະແດງ ${filtered.length} ຈາກທັງໝົດ ${state.products.length} ລາຍການ`;
      }

      if (filtered.length === 0) {
        grid.innerHTML = '';
        emptyState.classList.remove('hidden');
        return;
      }

      emptyState.classList.add('hidden');
      grid.innerHTML = filtered.map((prod) => {
        const avg = getAverageRating(prod.reviews);
        const revCount = (prod.reviews || []).length;
        const outOfStock = Number(prod.stock) <= 0;
        const defaultOption = (prod.options && prod.options.length > 0) ? prod.options[0] : '';

        return `
          <article class="bg-ivory rounded-3xl border border-stone-200/80 shadow-boutique hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col">
            <!-- รูปภาพสินค้า -->
            <div class="relative aspect-square bg-champagne overflow-hidden group cursor-pointer" onclick="openProductModal('${escapeHtml(prod.id)}')">
              <img
                src="${escapeHtml(prod.image)}"
                alt="${escapeHtml(prod.name)}"
                onerror="this.src='https://placehold.co/600x600/F3ECE1/8C6226?text=BOLANAN+SHOP'"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
              />
              <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                <span class="px-2.5 py-1 rounded-xl bg-obsidian/80 backdrop-blur-xs text-white text-[11px] font-semibold">
                  ${escapeHtml(prod.sku)}
                </span>
                <span class="px-2.5 py-1 rounded-xl bg-white/90 backdrop-blur-xs text-rosegold-dark text-[11px] font-semibold">
                  ${escapeHtml(prod.category)}
                </span>
              </div>
              ${outOfStock ? `
                <div class="absolute inset-0 bg-obsidian/55 flex items-center justify-center">
                  <span class="px-4 py-1.5 rounded-full bg-red-600 text-white text-xs font-bold">ສິນຄ້າໝົດຊົ່ວຄາວ</span>
                </div>
              ` : ''}
            </div>

            <!-- รายละเอียดการ์ด -->
            <div class="p-5 flex-1 flex flex-col justify-between gap-4">
              <div>
                <div class="flex items-center justify-between gap-2 text-xs text-muted mb-1.5">
                  <span class="inline-flex items-center gap-1 font-medium text-amber-600">
                    <span>★</span>
                    <span>${avg ? `${avg} (${revCount} ຣີວິວ)` : 'ຍັງບໍ່ມີຣີວິວ'}</span>
                  </span>
                  <span class="${outOfStock ? 'text-red-600 font-semibold' : 'text-emerald-700 font-medium'}">
                    ${outOfStock ? 'ໝົດສະຕັອກ' : `ຄົງເຫຼືອ ${Number(prod.stock)} ຊິ້ນ`}
                  </span>
                </div>

                <h3 onclick="openProductModal('${escapeHtml(prod.id)}')" class="font-bold text-base sm:text-lg text-obsidian line-clamp-2 cursor-pointer hover:text-gold-dark transition-colors">
                  ${escapeHtml(prod.name)}
                </h3>
              </div>

              <div>
                <div class="text-lg sm:text-xl font-bold text-gold-dark mb-3.5">
                  ${formatPrice(prod.priceLak)}
                </div>

                <div class="grid grid-cols-2 gap-2">
                  <button
                    type="button"
                    onclick="openProductModal('${escapeHtml(prod.id)}')"
                    class="py-2.5 px-3 rounded-2xl bg-champagne hover:bg-stone-200/80 text-charcoal text-xs font-semibold transition-all"
                  >
                    ເບິ່ງລາຍລະອຽດ &amp; ຣີວິວ
                  </button>
                  <button
                    type="button"
                    ${outOfStock ? 'disabled' : ''}
                    onclick="addToCart('${escapeHtml(prod.id)}', 1, '${escapeHtml(defaultOption)}')"
                    class="py-2.5 px-3 rounded-2xl font-semibold text-xs transition-all ${
                      outOfStock
                        ? 'bg-stone-200 text-stone-400 cursor-not-allowed'
                        : 'bg-gradient-to-r from-gold to-gold-dark text-white shadow-goldglow hover:brightness-105 active:scale-95'
                    }"
                  >
                    + ເພີ່ມລົງກະຕ່າ
                  </button>
                </div>
              </div>
            </div>
          </article>
        `;
      }).join('');
    }

    // =====================================================================
    // MODAL รายละเอียดสินค้าและรีวิว
    // =====================================================================
    function openProductModal(productId) {
      const prod = state.products.find((p) => p.id === productId);
      if (!prod) return;

      state.activeModalProductId = productId;
      document.getElementById('modalSkuBadge').textContent = prod.sku;
      document.getElementById('modalCategoryBadge').textContent = prod.category;

      const avg = getAverageRating(prod.reviews);
      const reviews = prod.reviews || [];
      const options = prod.options && prod.options.length > 0 ? prod.options : ['ແບບມາດຕະຖານ'];
      const outOfStock = Number(prod.stock) <= 0;

      const optionsHtml = options.map((opt, idx) => `
        <button
          type="button"
          data-opt="${escapeHtml(opt)}"
          onclick="selectModalOption(this)"
          class="modal-opt-btn px-3 py-1.5 rounded-xl text-xs font-semibold border transition-all ${
            idx === 0
              ? 'bg-obsidian text-white border-obsidian'
              : 'bg-cream text-charcoal border-stone-200 hover:border-gold'
          }"
        >
          ${escapeHtml(opt)}
        </button>
      `).join('');

      const reviewsListHtml = reviews.length > 0
        ? reviews.slice().reverse().map((rev) => `
          <div class="p-4 rounded-2xl bg-cream border border-stone-200/70 space-y-1.5">
            <div class="flex items-center justify-between gap-2">
              <div class="flex items-center gap-2">
                <span class="font-bold text-sm text-obsidian">${escapeHtml(rev.author)}</span>
                <span class="text-xs text-amber-500 font-semibold">${'★'.repeat(Number(rev.rating || 5))}${'☆'.repeat(5 - Number(rev.rating || 5))}</span>
              </div>
              <span class="text-[11px] text-muted">${escapeHtml(rev.date || '')}</span>
            </div>
            <p class="text-sm text-charcoal leading-relaxed">${escapeHtml(rev.comment)}</p>
          </div>
        `).join('')
        : `<p class="text-sm text-muted py-4 text-center bg-cream rounded-2xl border border-dashed border-stone-200">ຍັງບໍ່ມີຣີວິວສຳລັບສິນຄ້ານີ້ ເປັນຄົນທຳອິດທີ່ຣີວິວເລີຍ!</p>`;

      document.getElementById('productDetailBody').innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
          <div class="md:col-span-5">
            <div class="aspect-square rounded-2xl overflow-hidden bg-champagne border border-stone-200/70">
              <img
                src="${escapeHtml(prod.image)}"
                alt="${escapeHtml(prod.name)}"
                onerror="this.src='https://placehold.co/600x600/F3ECE1/8C6226?text=BOLANAN+SHOP'"
                class="w-full h-full object-cover"
              />
            </div>
          </div>

          <div class="md:col-span-7 space-y-4">
            <div>
              <div class="flex items-center gap-2 text-xs text-muted mb-1">
                <span class="text-amber-500 font-bold">★ ${avg ? avg : 'ໃໝ່'}</span>
                <span>•</span>
                <span>ຣີວິວ ${reviews.length} ລາຍການ</span>
                <span>•</span>
                <span class="${outOfStock ? 'text-red-600 font-semibold' : 'text-emerald-700 font-semibold'}">
                  ${outOfStock ? 'ໝົດສະຕັອກ' : `ມີສິນຄ້າ ${Number(prod.stock)} ຊິ້ນ`}
                </span>
              </div>
              <h2 class="text-xl sm:text-2xl font-bold text-obsidian">${escapeHtml(prod.name)}</h2>
              <div class="text-2xl font-bold text-gold-dark mt-2">${formatPrice(prod.priceLak)}</div>
            </div>

            <p class="text-sm text-charcoal leading-relaxed bg-cream p-4 rounded-2xl border border-stone-200/60">
              ${escapeHtml(prod.description)}
            </p>

            <div>
              <span class="block text-xs font-semibold text-charcoal mb-2">ເລືອກຕົວເລືອກ / ຂະໜາດ:</span>
              <div id="modalOptionGroup" class="flex flex-wrap gap-2">
                ${optionsHtml}
              </div>
            </div>

            <div class="pt-2 flex flex-wrap items-center gap-3">
              <button
                type="button"
                ${outOfStock ? 'disabled' : ''}
                onclick="addModalProductToCart('${escapeHtml(prod.id)}')"
                class="flex-1 py-3 px-5 rounded-2xl font-bold text-sm transition-all ${
                  outOfStock
                    ? 'bg-stone-200 text-stone-400 cursor-not-allowed'
                    : 'bg-gradient-to-r from-gold to-gold-dark text-white shadow-goldglow hover:brightness-105'
                }"
              >
                + ເພີ່ມລົງກະຕ່າ
              </button>
              <button type="button" onclick="closeProductModal()" class="py-3 px-5 rounded-2xl bg-champagne hover:bg-stone-200 text-charcoal font-semibold text-sm">
                ປິດ
              </button>
            </div>
          </div>
        </div>

        <!-- ส่วนอ่านและเขียนรีวิวสินค้า -->
        <div class="pt-6 border-t border-stone-200 grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-5 bg-cream p-4 sm:p-5 rounded-2xl border border-stone-200/80 h-fit">
            <h4 class="text-sm font-bold text-obsidian mb-3">✍️ ຂຽນຣີວິວ ແລະ ໃຫ້ຄະແນນສິນຄ້າ</h4>
            <form onsubmit="handleAddReview(event, '${escapeHtml(prod.id)}')" class="space-y-3">
              <div>
                <label class="block text-xs font-semibold text-charcoal mb-1">ຊື່ຜູ້ຣີວິວ *</label>
                <input type="text" id="revAuthor" required placeholder="ຊື່ຂອງທ່ານ" class="w-full px-3 py-2 rounded-xl bg-white border border-stone-200 focus:border-gold outline-none text-sm" />
              </div>

              <div>
                <label class="block text-xs font-semibold text-charcoal mb-1">ຄະແນນດາວ *</label>
                <select id="revRating" class="w-full px-3 py-2 rounded-xl bg-white border border-stone-200 focus:border-gold outline-none text-sm">
                  <option value="5">★★★★★ (5 ດາວ - ດີຫຼາຍ)</option>
                  <option value="4">★★★★☆ (4 ດາວ - ດີ)</option>
                  <option value="3">★★★☆☆ (3 ດາວ - ພໍໃຊ້)</option>
                  <option value="2">★★☆☆☆ (2 ດາວ)</option>
                  <option value="1">★☆☆☆☆ (1 ດາວ)</option>
                </select>
              </div>

              <div>
                <label class="block text-xs font-semibold text-charcoal mb-1">ຄວາມຄິດເຫັນ *</label>
                <textarea id="revComment" rows="3" required placeholder="ແບ່ງປັນຄວາມປະທັບໃຈຫຼັງໃຊ້ງານ..." class="w-full px-3 py-2 rounded-xl bg-white border border-stone-200 focus:border-gold outline-none text-sm"></textarea>
              </div>

              <button type="submit" class="w-full py-2.5 rounded-xl bg-obsidian hover:bg-stone-800 text-white font-semibold text-xs sm:text-sm transition-all">
                ສົ່ງຣີວິວສິນຄ້າ
              </button>
            </form>
          </div>

          <div class="lg:col-span-7 space-y-3">
            <h4 class="text-sm font-bold text-obsidian">💬 ຣີວິວຈາກລູກຄ້າ (${reviews.length})</h4>
            <div class="space-y-2.5 max-h-72 overflow-y-auto pr-1">
              ${reviewsListHtml}
            </div>
          </div>
        </div>
      `;

      document.getElementById('productDetailModal').classList.remove('hidden');
    }

    function selectModalOption(btn) {
      document.querySelectorAll('.modal-opt-btn').forEach((b) => {
        b.className = 'modal-opt-btn px-3 py-1.5 rounded-xl text-xs font-semibold border transition-all bg-cream text-charcoal border-stone-200 hover:border-gold';
      });
      btn.className = 'modal-opt-btn px-3 py-1.5 rounded-xl text-xs font-semibold border transition-all bg-obsidian text-white border-obsidian';
    }

    function addModalProductToCart(productId) {
      const activeOptBtn = document.querySelector('.modal-opt-btn.bg-obsidian');
      const option = activeOptBtn ? activeOptBtn.getAttribute('data-opt') : '';
      addToCart(productId, 1, option);
      closeProductModal();
      openCartDrawer();
    }

    function closeProductModal() {
      state.activeModalProductId = null;
      document.getElementById('productDetailModal').classList.add('hidden');
    }

    function handleAddReview(event, productId) {
      event.preventDefault();
      const author = document.getElementById('revAuthor').value.trim();
      const rating = Number(document.getElementById('revRating').value || 5);
      const comment = document.getElementById('revComment').value.trim();

      if (!author || !comment) return;

      const prodIndex = state.products.findIndex((p) => p.id === productId);
      if (prodIndex === -1) return;

      if (!Array.isArray(state.products[prodIndex].reviews)) {
        state.products[prodIndex].reviews = [];
      }

      const today = new Date().toISOString().slice(0, 10);
      state.products[prodIndex].reviews.push({
        id: 'rev-' + Date.now(),
        author,
        rating,
        comment,
        date: today
      });

      saveProducts();
      renderStorefront();
      openProductModal(productId);
      if (state.isAdminAuthenticated) {
        renderAdminDashboard();
      }
      showToast('ບັນທຶກຣີວິວສິນຄ້າຮຽບຮ້ອຍແລ້ວ');
    }

    // =====================================================================
    // ตะกร้าสินค้าและการสั่งซื้อ (CART & CHECKOUT)
    // =====================================================================
    function openCartDrawer() {
      renderCartDrawer();
      document.getElementById('cartDrawerOverlay').classList.remove('hidden');
      document.getElementById('cartDrawer').classList.remove('hidden');
    }

    function closeCartDrawer() {
      document.getElementById('cartDrawerOverlay').classList.add('hidden');
      document.getElementById('cartDrawer').classList.add('hidden');
    }

    function addToCart(productId, qtyToAdd = 1, option = '') {
      const prod = state.products.find((p) => p.id === productId);
      if (!prod) return;

      if (Number(prod.stock) <= 0) {
        showToast('ສິນຄ້ານີ້ໝົດສະຕັອກແລ້ວ', 'error');
        return;
      }

      const chosenOption = option || ((prod.options && prod.options[0]) || '');
      const existingIndex = state.cart.findIndex(
        (item) => item.productId === productId && item.option === chosenOption
      );

      const currentQtyInCart = existingIndex > -1 ? state.cart[existingIndex].qty : 0;
      if (currentQtyInCart + qtyToAdd > Number(prod.stock)) {
        showToast(`ສາມາດເພີ່ມໄດ້ສູງສຸດຕາມສະຕັອກຄົງເຫຼືອ (${prod.stock} ຊິ້ນ)`, 'error');
        return;
      }

      if (existingIndex > -1) {
        state.cart[existingIndex].qty += qtyToAdd;
      } else {
        state.cart.push({
          productId: prod.id,
          sku: prod.sku,
          name: prod.name,
          priceLak: Number(prod.priceLak),
          image: prod.image,
          option: chosenOption,
          qty: qtyToAdd
        });
      }

      saveCart();
      updateCartBadge();
      renderCartDrawer();
      showToast(`ເພີ່ມ "${prod.name}" ລົງກະຕ່າແລ້ວ`);
    }

    function updateCartQty(index, delta) {
      const item = state.cart[index];
      if (!item) return;

      const prod = state.products.find((p) => p.id === item.productId);
      const maxStock = prod ? Number(prod.stock) : 99;
      const nextQty = item.qty + delta;

      if (nextQty <= 0) {
        removeCartItem(index);
        return;
      }

      if (nextQty > maxStock) {
        showToast(`ຈຳນວນເກີນສະຕັອກຄົງເຫຼືອ (${maxStock} ຊິ້ນ)`, 'error');
        return;
      }

      item.qty = nextQty;
      saveCart();
      updateCartBadge();
      renderCartDrawer();
    }

    function removeCartItem(index) {
      state.cart.splice(index, 1);
      saveCart();
      updateCartBadge();
      renderCartDrawer();
    }

    function updateCartBadge() {
      const totalQty = state.cart.reduce((sum, item) => sum + Number(item.qty || 0), 0);
      const badge = document.getElementById('cartBadge');
      const countText = document.getElementById('cartItemCountText');
      if (badge) badge.textContent = totalQty;
      if (countText) countText.textContent = `${totalQty} ລາຍການ`;
    }

    function renderCartDrawer() {
      const listEl = document.getElementById('cartItemsList');
      const checkoutForm = document.getElementById('checkoutForm');
      const totalDisplay = document.getElementById('cartTotalDisplay');

      updateCartBadge();

      if (state.cart.length === 0) {
        listEl.innerHTML = `
          <div class="text-center py-12 bg-cream rounded-2xl border border-dashed border-stone-200">
            <div class="text-3xl mb-2">🛒</div>
            <p class="text-sm font-semibold text-charcoal">ຍັງບໍ່ມີສິນຄ້າໃນກະຕ່າ</p>
            <p class="text-xs text-muted mt-1">ເລືອກສິນຄ້າທີ່ທ່ານມັກເພື່ອເລີ່ມສັ່ງຊື້</p>
          </div>
        `;
        checkoutForm.classList.add('hidden');
        return;
      }

      let totalLak = 0;
      listEl.innerHTML = state.cart.map((item, idx) => {
        const lineTotal = Number(item.priceLak) * Number(item.qty);
        totalLak += lineTotal;

        return `
          <div class="flex gap-3 p-3 rounded-2xl bg-cream border border-stone-200/80">
            <img
              src="${escapeHtml(item.image)}"
              alt="${escapeHtml(item.name)}"
              onerror="this.src='https://placehold.co/120x120/F3ECE1/8C6226?text=BOLANAN'"
              class="w-16 h-16 rounded-xl object-cover border border-stone-200 shrink-0"
            />
            <div class="flex-1 min-w-0">
              <div class="flex items-start justify-between gap-2">
                <h5 class="text-xs sm:text-sm font-bold text-obsidian line-clamp-1">${escapeHtml(item.name)}</h5>
                <button type="button" onclick="removeCartItem(${idx})" class="text-xs text-muted hover:text-red-600 font-bold">✕</button>
              </div>
              ${item.option ? `<p class="text-[11px] text-rosegold-dark font-medium">ຕົວເລືອກ: ${escapeHtml(item.option)}</p>` : ''}
              <div class="flex items-center justify-between mt-2">
                <div class="inline-flex items-center rounded-xl bg-white border border-stone-200">
                  <button type="button" onclick="updateCartQty(${idx}, -1)" class="px-2.5 py-1 text-xs font-bold text-charcoal hover:bg-stone-100 rounded-l-xl">−</button>
                  <span class="px-2.5 py-1 text-xs font-bold text-obsidian">${item.qty}</span>
                  <button type="button" onclick="updateCartQty(${idx}, 1)" class="px-2.5 py-1 text-xs font-bold text-charcoal hover:bg-stone-100 rounded-r-xl">+</button>
                </div>
                <span class="text-xs sm:text-sm font-bold text-gold-dark">${formatPrice(lineTotal)}</span>
              </div>
            </div>
          </div>
        `;
      }).join('');

      totalDisplay.textContent = formatPrice(totalLak);
      checkoutForm.classList.remove('hidden');
    }

    function handleCheckoutSubmit(event) {
      event.preventDefault();
      if (state.cart.length === 0) return;

      const customerName = document.getElementById('custName').value.trim();
      const phone = document.getElementById('custPhone').value.trim();
      const address = document.getElementById('custAddress').value.trim();
      const note = document.getElementById('custNote').value.trim();

      if (!customerName || !phone || !address) {
        showToast('ກະລຸນາກອກຂໍ້ມູນການຈັດສົ່ງໃຫ້ຄົບຖ້ວນ', 'error');
        return;
      }

      // ตรวจสอบสต็อกและหักจำนวนสต็อกสินค้า
      for (const item of state.cart) {
        const prod = state.products.find((p) => p.id === item.productId);
        if (!prod || Number(prod.stock) < Number(item.qty)) {
          showToast(`ສິນຄ້າ "${item.name}" ມີສະຕັອກບໍ່ພຽງພໍ`, 'error');
          return;
        }
      }

      state.cart.forEach((item) => {
        const prod = state.products.find((p) => p.id === item.productId);
        if (prod) {
          prod.stock = Math.max(0, Number(prod.stock) - Number(item.qty));
        }
      });

      const totalLak = state.cart.reduce((sum, item) => sum + Number(item.priceLak) * Number(item.qty), 0);
      const now = new Date();
      const formattedDate = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')} ${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;

      const newOrder = {
        id: 'ORD-' + Date.now().toString().slice(-6),
        createdAt: formattedDate,
        customerName,
        phone,
        address,
        note,
        status: 'ລໍຖ້າຢືນຢັນ',
        totalLak,
        items: state.cart.map((c) => ({ ...c }))
      };

      state.orders.unshift(newOrder);
      state.cart = [];

      saveProducts();
      saveOrders();
      saveCart();

      document.getElementById('checkoutForm').reset();
      updateCartBadge();
      renderCartDrawer();
      renderStorefront();
      if (state.isAdminAuthenticated) {
        renderAdminDashboard();
      }
      closeCartDrawer();
      showToast(`ຢືນຢັນຄຳສັ່ງຊື້ ${newOrder.id} ສຳເລັດ! ຮ້ານ BOLANAN SHOP ໄດ້ຮັບຂໍ້ມູນແລ້ວ`);
    }

    // =====================================================================
    // ส่วนหน้าผู้ดูแลระบบ (ADMIN DASHBOARD)
    // =====================================================================
    function switchAdminTab(tabName) {
      state.activeAdminTab = tabName;
      const tabProd = document.getElementById('adminTabProducts');
      const tabOrd = document.getElementById('adminTabOrders');
      const panelProd = document.getElementById('adminProductsPanel');
      const panelOrd = document.getElementById('adminOrdersPanel');

      if (tabName === 'orders') {
        tabOrd.className = 'px-5 py-2.5 rounded-xl text-sm font-semibold bg-obsidian text-white shadow-sm transition-all flex items-center gap-2';
        tabProd.className = 'px-5 py-2.5 rounded-xl text-sm font-semibold text-charcoal hover:text-obsidian transition-all';
        panelProd.classList.add('hidden');
        panelOrd.classList.remove('hidden');
        renderAdminOrders();
      } else {
        tabProd.className = 'px-5 py-2.5 rounded-xl text-sm font-semibold bg-obsidian text-white shadow-sm transition-all';
        tabOrd.className = 'px-5 py-2.5 rounded-xl text-sm font-semibold text-charcoal hover:text-obsidian transition-all flex items-center gap-2';
        panelOrd.classList.add('hidden');
        panelProd.classList.remove('hidden');
        renderAdminProductsTable();
      }
    }

    function renderAdminDashboard() {
      const totalProducts = state.products.length;
      const pendingOrders = state.orders.filter((o) => o.status === 'ລໍຖ້າຢືນຢັນ').length;
      const totalOrders = state.orders.length;

      const estimatedSalesLak = state.orders
        .filter((o) => o.status !== 'ຍົກເລີກ')
        .reduce((sum, o) => sum + Number(o.totalLak || 0), 0);

      const totalReviews = state.products.reduce((sum, p) => sum + ((p.reviews && p.reviews.length) || 0), 0);

      document.getElementById('statTotalProducts').textContent = totalProducts;
      document.getElementById('statPendingOrders').textContent = pendingOrders;
      document.getElementById('statTotalOrdersLabel').textContent = `ຈາກຄຳສັ່ງຊື້ທັງໝົດ ${totalOrders} ລາຍການ`;
      document.getElementById('statEstimatedSales').textContent = formatPrice(estimatedSalesLak);
      document.getElementById('statTotalReviews').textContent = totalReviews;
      document.getElementById('adminOrderBadge').textContent = pendingOrders;

      renderAdminProductsTable();
      renderAdminOrders();
    }

    function handleImageFileUpload(event) {
      const file = event.target.files && event.target.files[0];
      if (!file) return;

      const reader = new FileReader();
      reader.onload = function (e) {
        const dataUrl = e.target.result;
        document.getElementById('prodImageUrl').value = dataUrl;
        document.getElementById('prodImagePreview').src = dataUrl;
      };
      reader.readAsDataURL(file);
    }

    function syncImagePreviewFromUrl() {
      const url = document.getElementById('prodImageUrl').value.trim();
      const preview = document.getElementById('prodImagePreview');
      if (url) {
        preview.src = url;
      } else {
        preview.src = 'https://placehold.co/120x120/F3ECE1/8C6226?text=BOLANAN';
      }
    }

    function applySamplePreset(presetKey) {
      const preset = SAMPLE_PRESETS[presetKey];
      if (!preset) return;
      document.getElementById('prodImageUrl').value = preset.url;
      document.getElementById('prodImagePreview').src = preset.url;
      showToast(`ເລືອກຮູບຕົວຢ່າງ ${preset.label} ແລ້ວ`);
    }

    function resetProductForm() {
      document.getElementById('productForm').reset();
      document.getElementById('editingProductId').value = '';
      document.getElementById('productFormTitle').textContent = '➕ ເພີ່ມສິນຄ້າໃໝ່';
      document.getElementById('submitProductBtn').textContent = 'ບັນທຶກສິນຄ້າລົງໜ້າຮ້ານ';
      document.getElementById('cancelEditBtn').classList.add('hidden');
      document.getElementById('prodImagePreview').src = 'https://placehold.co/120x120/F3ECE1/8C6226?text=BOLANAN';
    }

    function handleSaveProduct(event) {
      event.preventDefault();

      const editId = document.getElementById('editingProductId').value.trim();
      const sku = document.getElementById('prodSku').value.trim();
      const name = document.getElementById('prodName').value.trim();
      const category = document.getElementById('prodCategory').value;
      const priceLak = Number(document.getElementById('prodPriceLak').value || 0);
      const stock = Math.max(0, Number(document.getElementById('prodStock').value || 0));
      const rawOptions = document.getElementById('prodOptions').value.trim();
      const description = document.getElementById('prodDesc').value.trim();
      const imageUrl = document.getElementById('prodImageUrl').value.trim() || 'https://placehold.co/600x600/F3ECE1/8C6226?text=BOLANAN+SHOP';

      const options = rawOptions
        ? rawOptions.split(',').map((s) => s.trim()).filter(Boolean)
        : ['ແບບມາດຕະຖານ'];

      if (editId) {
        const idx = state.products.findIndex((p) => p.id === editId);
        if (idx > -1) {
          state.products[idx] = {
            ...state.products[idx],
            sku,
            name,
            category,
            priceLak,
            stock,
            options,
            description,
            image: imageUrl
          };
          showToast(`ແກ້ໄຂສິນຄ້າ "${name}" ສຳເລັດ`);
        }
      } else {
        const newProd = {
          id: 'prod-' + Date.now(),
          sku,
          name,
          category,
          priceLak,
          stock,
          options,
          description,
          image: imageUrl,
          reviews: []
        };
        state.products.unshift(newProd);
        showToast(`ເພີ່ມສິນຄ້າ "${name}" ລົງໜ້າຮ້ານແລ້ວ`);
      }

      saveProducts();
      resetProductForm();
      renderStorefront();
      renderAdminDashboard();
    }

    function startEditProduct(productId) {
      const prod = state.products.find((p) => p.id === productId);
      if (!prod) return;

      switchAdminTab('products');
      document.getElementById('editingProductId').value = prod.id;
      document.getElementById('prodSku').value = prod.sku;
      document.getElementById('prodName').value = prod.name;
      document.getElementById('prodCategory').value = prod.category;
      document.getElementById('prodPriceLak').value = prod.priceLak;
      document.getElementById('prodStock').value = prod.stock;
      document.getElementById('prodOptions').value = (prod.options || []).join(', ');
      document.getElementById('prodDesc').value = prod.description;
      document.getElementById('prodImageUrl').value = prod.image || '';
      document.getElementById('prodImagePreview').src = prod.image || 'https://placehold.co/120x120/F3ECE1/8C6226?text=BOLANAN';

      document.getElementById('productFormTitle').textContent = `✏️ ແກ້ໄຂສິນຄ້າ (${prod.sku})`;
      document.getElementById('submitProductBtn').textContent = 'ອັບເດດຂໍ້ມູນສິນຄ້າ';
      document.getElementById('cancelEditBtn').classList.remove('hidden');

      window.scrollTo({ top: 180, behavior: 'smooth' });
    }

    function deleteProduct(productId) {
      const prod = state.products.find((p) => p.id === productId);
      if (!prod) return;

      state.products = state.products.filter((p) => p.id !== productId);
      state.cart = state.cart.filter((c) => c.productId !== productId);

      saveProducts();
      saveCart();
      updateCartBadge();
      renderStorefront();
      renderAdminDashboard();
      showToast(`ລຶບສິນຄ້າ "${prod.name}" ອອກຈາກໜ້າຮ້ານແລ້ວ`, 'info');
    }

    function renderAdminProductsTable() {
      const tbody = document.getElementById('adminProductsTableBody');
      const badge = document.getElementById('adminProdCountBadge');
      if (badge) badge.textContent = `${state.products.length} ລາຍການ`;

      if (state.products.length === 0) {
        tbody.innerHTML = `
          <tr>
            <td colspan="5" class="py-10 text-center text-muted text-sm">ຍັງບໍ່ມີສິນຄ້າໃນລະບົບ</td>
          </tr>
        `;
        return;
      }

      tbody.innerHTML = state.products.map((prod) => `
        <tr class="hover:bg-cream/70 transition-colors">
          <td class="py-3 pr-3">
            <div class="flex items-center gap-3">
              <img
                src="${escapeHtml(prod.image)}"
                alt="${escapeHtml(prod.name)}"
                onerror="this.src='https://placehold.co/100x100/F3ECE1/8C6226?text=BOLANAN'"
                class="w-11 h-11 rounded-xl object-cover border border-stone-200 shrink-0"
              />
              <div>
                <div class="text-[11px] font-bold text-gold-dark">${escapeHtml(prod.sku)}</div>
                <div class="font-semibold text-obsidian line-clamp-1">${escapeHtml(prod.name)}</div>
              </div>
            </div>
          </td>
          <td class="py-3 px-3 text-xs text-charcoal">${escapeHtml(prod.category)}</td>
          <td class="py-3 px-3 font-bold text-obsidian whitespace-nowrap">${formatPrice(prod.priceLak)}</td>
          <td class="py-3 px-3 whitespace-nowrap">
            <span class="px-2.5 py-1 rounded-full text-xs font-bold ${
              Number(prod.stock) <= 0
                ? 'bg-red-100 text-red-700'
                : Number(prod.stock) <= 5
                  ? 'bg-amber-100 text-amber-800'
                  : 'bg-emerald-100 text-emerald-700'
            }">
              ${Number(prod.stock)} ຊິ້ນ
            </span>
          </td>
          <td class="py-3 pl-3 text-right whitespace-nowrap">
            <div class="inline-flex items-center gap-1.5">
              <button type="button" onclick="startEditProduct('${escapeHtml(prod.id)}')" class="px-3 py-1.5 rounded-xl bg-champagne hover:bg-stone-200 text-xs font-semibold text-obsidian">
                ແກ້ໄຂ
              </button>
              <button type="button" onclick="deleteProduct('${escapeHtml(prod.id)}')" class="px-3 py-1.5 rounded-xl bg-red-50 hover:bg-red-100 text-xs font-semibold text-red-600">
                ລຶບ
              </button>
            </div>
          </td>
        </tr>
      `).join('');
    }

    function getStatusBadgeStyle(status) {
      switch (status) {
        case 'ສຳເລັດແລ້ວ':
          return 'bg-emerald-100 text-emerald-800 border-emerald-200';
        case 'ກຳລັງກະກຽມ/ຈັດສົ່ງ':
          return 'bg-sky-100 text-sky-800 border-sky-200';
        case 'ຍົກເລີກ':
          return 'bg-red-100 text-red-700 border-red-200';
        default:
          return 'bg-amber-100 text-amber-800 border-amber-200';
      }
    }

    function renderAdminOrders() {
      const container = document.getElementById('adminOrdersList');
      if (!container) return;

      if (state.orders.length === 0) {
        container.innerHTML = `
          <div class="text-center py-12 bg-cream rounded-2xl border border-dashed border-stone-200">
            <p class="text-sm font-semibold text-charcoal">ຍັງບໍ່ມີຄຳສັ່ງຊື້ຈາກລູກຄ້າ</p>
          </div>
        `;
        return;
      }

      const statuses = ['ລໍຖ້າຢືນຢັນ', 'ກຳລັງກະກຽມ/ຈັດສົ່ງ', 'ສຳເລັດແລ້ວ', 'ຍົກເລີກ'];

      container.innerHTML = state.orders.map((ord) => {
        const itemsHtml = (ord.items || []).map((it) => `
          <li class="flex items-center justify-between text-xs sm:text-sm py-1.5 border-b border-stone-100 last:border-0">
            <div>
              <span class="font-semibold text-obsidian">${escapeHtml(it.name)}</span>
              <span class="text-muted">(${escapeHtml(it.sku)})</span>
              ${it.option ? `<span class="text-rosegold-dark text-xs">• ${escapeHtml(it.option)}</span>` : ''}
              <span class="text-charcoal font-medium">× ${it.qty}</span>
            </div>
            <span class="font-bold text-charcoal">${formatPrice(Number(it.priceLak) * Number(it.qty))}</span>
          </li>
        `).join('');

        const statusOptionsHtml = statuses.map((st) => `
          <option value="${escapeHtml(st)}" ${ord.status === st ? 'selected' : ''}>${escapeHtml(st)}</option>
        `).join('');

        return `
          <div class="p-5 rounded-3xl bg-cream border border-stone-200/80 space-y-4">
            <div class="flex flex-wrap items-start justify-between gap-3 pb-3 border-b border-stone-200/70">
              <div>
                <div class="flex flex-wrap items-center gap-2">
                  <span class="font-bold text-base text-obsidian">${escapeHtml(ord.id)}</span>
                  <span class="px-3 py-1 rounded-full text-xs font-bold border ${getStatusBadgeStyle(ord.status)}">
                    ${escapeHtml(ord.status)}
                  </span>
                  <span class="text-xs text-muted">${escapeHtml(ord.createdAt)}</span>
                </div>
                <div class="mt-2 text-sm text-charcoal space-y-0.5">
                  <p><strong>ຜູ້ສັ່ງຊື້:</strong> ${escapeHtml(ord.customerName)} • <strong>ໂທ:</strong> ${escapeHtml(ord.phone)}</p>
                  <p><strong>ທີ່ຢູ່:</strong> ${escapeHtml(ord.address)}</p>
                  ${ord.note ? `<p class="text-xs text-rosegold-dark"><strong>ໝາຍເຫດ:</strong> ${escapeHtml(ord.note)}</p>` : ''}
                </div>
              </div>

              <div class="flex flex-col sm:items-end gap-2">
                <span class="text-xs text-muted">ຍອດຄຳສັ່ງຊື້</span>
                <span class="text-lg font-bold text-gold-dark">${formatPrice(ord.totalLak)}</span>
                <select
                  onchange="updateOrderStatus('${escapeHtml(ord.id)}', this.value)"
                  class="px-3 py-2 rounded-xl bg-white border border-stone-200 focus:border-gold outline-none text-xs font-semibold text-obsidian"
                >
                  ${statusOptionsHtml}
                </select>
              </div>
            </div>

            <ul class="bg-white/80 rounded-2xl p-3.5 border border-stone-200/60">
              ${itemsHtml}
            </ul>
          </div>
        `;
      }).join('');
    }

    function updateOrderStatus(orderId, newStatus) {
      const idx = state.orders.findIndex((o) => o.id === orderId);
      if (idx === -1) return;
      state.orders[idx].status = newStatus;
      saveOrders();
      renderAdminDashboard();
      showToast(`ປ່ຽນສະຖານະຄຳສັ່ງຊື້ ${orderId} ເປັນ "${newStatus}" ແລ້ວ`);
    }

    function resetDemoData() {
      state.products = JSON.parse(JSON.stringify(SEED_PRODUCTS));
      state.orders = JSON.parse(JSON.stringify(SEED_ORDERS));
      state.cart = [];
      saveProducts();
      saveOrders();
      saveCart();
      resetProductForm();
      renderAll();
      showToast('ຣີເຊັດຂໍ້ມູນຕົວຢ່າງ BOLANAN SHOP ຄືນໃໝ່ສຳເລັດ');
    }

    function renderAll() {
      updateCurrencyButtons();
      updateCartBadge();
      renderStorefront();
      renderCartDrawer();
      if (state.isAdminAuthenticated) {
        renderAdminDashboard();
      }
    }

    // เริ่มต้นทำงานเมื่อโหลดหน้าเว็บเสร็จสมบูรณ์
    window.addEventListener('DOMContentLoaded', () => {
      const yearEl = document.getElementById('footerYear');
      if (yearEl) {
        yearEl.textContent = Math.max(2026, new Date().getFullYear());
      }
      loadFromStorage();
      renderAll();
    });
  </script>
</body>
</html>
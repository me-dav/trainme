---
format: 1
id: rt-reporting-remediation
course:
  slug: redteam
  title: Red Team (Lab Pentest)
  description: Sisi ofensif dari DevSecOps — metodologi red team dipelajari di lab terisolasi milik sendiri (VirtualBox host-only, Kali Linux + Metasploitable 2) untuk memahami cara penyerang bekerja dan membangun pertahanannya (purple team). Recon, enumerasi, analisis kerentanan, eksploitasi, post-exploitation, dan pelaporan. SEMUA hanya pada target milik sendiri dengan izin; teknik dipetakan ke kontrol pertahanan di board DevSecOps.
title: Reporting & Remediasi
summary: "Tahap yang membuat pentest BERNILAI: menerjemahkan temuan jadi aksi. Modul ini: struktur laporan profesional (executive summary + detail teknis), rating severity (CVSS + risk-based), bukti & reproduksi (confirmed vs potential), rekomendasi remediasi berprioritas & actionable, menyesuaikan audiens (pimpinan vs teknis), dan siklus retest/lifecycle. Laporan yang baik mengubah 'kami menemukan lubang' jadi 'kami perbaiki yang paling penting dulu'. Sintesis & praktik standar industri."
order: 10
version: 1
status: verified
updated: '2026-11-30'
tested_on:
  - 'Modul ini praktik PELAPORAN standar industri (PTES/OWASP/CVSS) — tidak memerlukan lab; merangkum temuan dari modul 01-09'
  - 'Contoh severity & remediasi merujuk temuan Metasploitable yang dibahas di modul-modul sebelumnya'
  - Semua defensif; tujuan laporan adalah mendorong perbaikan terprioritas (menutup board dengan nilai nyata)
objectives:
  - id: structure
    text: Menyusun struktur laporan pentest yang profesional
  - id: severity
    text: Memberi rating severity (CVSS) & konteks risiko
  - id: evidence
    text: Menyajikan bukti & langkah reproduksi (confirmed vs potential)
  - id: remediation
    text: Menulis rekomendasi remediasi berprioritas & actionable
  - id: audience
    text: Menyesuaikan laporan ke audiens (eksekutif vs teknis)
  - id: lifecycle
    text: Memahami retest & siklus perbaikan berkelanjutan
sources:
  - title: PTES — Reporting
    url: http://www.pentest-standard.org/index.php/Reporting
  - title: OWASP WSTG — Reporting
    url: https://owasp.org/www-project-web-security-testing-guide/
  - title: FIRST — CVSS
    url: https://www.first.org/cvss/
  - title: NIST SP 800-115 — Technical Guide to Security Testing
    url: https://csrc.nist.gov/pubs/sp/800/115/final
  - title: OWASP Risk Rating Methodology
    url: https://owasp.org/www-community/OWASP_Risk_Rating_Methodology
  - title: SANS — Writing a Penetration Testing Report
    url: https://www.sans.org/white-papers/33343/
questions:
  # ---------------------------------------------------------------- Tier A
  - id: a01
    tier: A
    type: text
    objective: structure
    prompt: Mengapa tahap reporting sering disebut bagian TERPENTING dari sebuah pentest?
    answers: ['laporan adalah produk yang diterima klien; temuan hebat tak bernilai jika tak dikomunikasikan agar bisa ditindaklanjuti & diperbaiki']
    patterns: ['laporan[^\n]*(produk|deliverable|yang diterima klien)', '(temuan|hasil)[^\n]*(tak bernilai|percuma|sia-sia)[^\n]*(jika|tanpa)[^\n]*(komunikasi|ditindaklanjuti|laporan)', '(ditindaklanjuti|diperbaiki|aksi)[^\n]*(temuan|laporan)']
    tests:
      fail: ['reporting tidak penting', 'cukup kirim output tool', 'temuan saja sudah cukup', 'laporan hanya formalitas']
    explanation: 'Laporan adalah **produk/deliverable** yang diterima klien — bukan proses hacking-nya. Temuan paling hebat tak bernilai jika tak dikomunikasikan sehingga organisasi bisa **menindaklanjuti & memperbaiki**. Pentester bisa membobol segalanya, tapi jika laporannya kacau/tak actionable, klien tak tahu apa yang harus diperbaiki & mengapa — pentest jadi sia-sia. Reporting menerjemahkan "kami menemukan lubang" jadi "perbaiki X dulu karena Y". Ini tahap yang mengubah usaha teknis jadi **nilai bisnis** & keamanan nyata (board DevSecOps: temuan → prioritas pertahanan). Keterampilan menulis & mengomunikasikan sama pentingnya dengan keterampilan teknis dalam profesi ini.'
    source: http://www.pentest-standard.org/index.php/Reporting

  - id: a02
    tier: A
    type: text
    objective: structure
    prompt: Sebutkan dua bagian utama laporan pentest dan untuk siapa masing-masing.
    answers: ['executive summary (untuk pimpinan/non-teknis — ringkas risiko bisnis & dampak) dan technical details (untuk tim teknis — temuan, bukti, reproduksi, remediasi)']
    patterns: ['executive summary[^\n]*(pimpinan|eksekutif|non-?teknis|bisnis)', '(technical|teknis)[^\n]*(detail|temuan)[^\n]*(tim teknis|engineer|developer)', '(ringkas|risiko bisnis)[^\n]*(detail|teknis)']
    tests:
      fail: ['hanya satu bagian', 'semuanya teknis', 'tidak ada pembagian audiens', 'hanya daftar CVE']
    explanation: 'Laporan pentest punya (minimal) dua bagian untuk dua audiens: **Executive Summary** — untuk pimpinan/manajemen (non-teknis): ringkasan risiko **bisnis**, dampak, postur keamanan keseluruhan, rekomendasi strategis — singkat, tanpa jargon. **Technical Details** — untuk tim teknis (engineer/developer): tiap temuan dengan deskripsi, severity, **bukti**, langkah **reproduksi**, dan **remediasi** spesifik. Memisahkan keduanya penting karena audiens berbeda butuh info berbeda (a11): eksekutif memutuskan anggaran/prioritas dari risiko bisnis; teknisi memperbaiki dari detail. Laporan yang hanya teknis membuat pimpinan tak paham urgensi; yang hanya ringkas membuat teknisi tak bisa bertindak. Keduanya wajib.'
    source: https://www.sans.org/white-papers/33343/

  - id: a03
    tier: A
    type: text
    objective: severity
    prompt: Dalam memberi severity temuan, mengapa CVSS saja tidak cukup dan perlu konteks risiko?
    answers: ['CVSS adalah severity teknis generik; risiko nyata bergantung konteks (nilai aset, eksposur, eksploitasi aktif, mitigasi) — temuan sama bisa beda risiko antar-organisasi']
    patterns: ['cvss[^\n]*(teknis|generik|umum)', 'risiko (nyata|sebenarnya)[^\n]*(konteks|aset|eksposur|bisnis)', '(nilai aset|eksposur|eksploitasi aktif|mitigasi)']
    tests:
      fail: ['cvss selalu cukup', 'konteks tidak penting', 'semua temuan sama risiko', 'risiko = cvss persis']
    explanation: 'CVSS (modul 04 a03) memberi severity **teknis generik** (0-10) — berguna & standar, tapi **risiko nyata bergantung konteks** (board DevSecOps modul 04 a15): nilai/sensitivitas aset terdampak, apakah terekspos internet, apakah ada eksploitasi aktif (CISA KEV), dan mitigasi yang sudah ada. Temuan CVSS 9.8 di sistem internal tanpa exploit publik bisa kurang mendesak dari 7.5 di server internet yang sedang dieksploitasi. Jadi laporan yang baik memberi CVSS **plus konteks** — severity disesuaikan risiko organisasi (OWASP Risk Rating: likelihood × impact). Ini membantu prioritas remediasi yang tepat (a07). Menyodorkan CVSS mentah tanpa konteks bisa menyesatkan prioritas klien. Severity teknis + konteks bisnis = risiko yang actionable.'
    source: https://www.first.org/cvss/

  - id: a04
    tier: A
    type: text
    objective: evidence
    prompt: Mengapa tiap temuan harus menyertakan bukti & langkah reproduksi?
    answers: ['agar klien bisa memverifikasi temuan itu nyata, memahami cara kerjanya, dan mengonfirmasi perbaikan berhasil (retest) — kredibilitas & actionability']
    patterns: ['(verifikasi|konfirmasi|buktikan)[^\n]*(nyata|temuan|benar)', '(reproduksi|ulangi)[^\n]*(perbaikan|retest|berhasil|konfirmasi|verifikasi)', '(kredibilitas|dipercaya|actionable)']
    tests:
      fail: ['bukti tidak perlu', 'percaya saja pentester', 'reproduksi membuang waktu', 'cukup bilang ada lubang']
    explanation: 'Bukti (screenshot shell, output, request/response) & langkah reproduksi membuat temuan: **kredibel** (klien bisa memverifikasi ini nyata, bukan klaim kosong — "percaya deh" tak cukup), **dapat dipahami** (tim teknis mengerti cara kerjanya untuk memperbaiki akar), dan **dapat diverifikasi ulang** (retest setelah perbaikan — a15). Tanpa reproduksi, developer tak bisa mengonfirmasi perbaikannya benar. Ini juga membedakan **confirmed** (terbukti, dengan bukti) dari **potential** (dugaan scanner — modul 04 a13): temuan confirmed dengan bukti dampak jauh lebih menggerakkan (modul 08 b15). Dokumentasi sepanjang engagement (modul 01) membuat bagian ini mudah disusun. Bukti = kredibilitas + actionability. Laporan tanpa bukti mudah diabaikan/diragukan.'
    source: https://owasp.org/www-project-web-security-testing-guide/

  - id: a05
    tier: A
    type: text
    objective: remediation
    prompt: Apa ciri rekomendasi remediasi yang baik?
    answers: ['spesifik, actionable, dan menyasar akar masalah (bukan sekadar gejala), dengan prioritas jelas — developer tahu persis apa yang harus dilakukan']
    patterns: ['spesifik|actionable|konkret', '(akar|root cause)[^\n]*(bukan|lebih dari)[^\n]*(gejala)', '(prioritas (jelas|yang jelas)|developer tahu|langkah jelas)']
    tests:
      fail: ['sekadar "perbaiki keamanannya"', 'umum tanpa langkah', 'hanya sebut masalah', 'tanpa prioritas']
    explanation: 'Remediasi yang baik: **spesifik & actionable** ("ganti query string-concat dengan prepared statement di `login.php` baris X", bukan "perbaiki SQLi"), menyasar **akar masalah** (prepared statement, bukan "escape tanda kutip" yang gejala — modul 06), dengan **prioritas jelas** (apa dulu, a07), dan jika mungkin referensi/contoh. Developer harus tahu **persis** apa yang dilakukan tanpa menebak. Rekomendasi vague ("tingkatkan keamanan", "pasang WAF") tak membantu & sering salah sasaran (WAF bukan pengganti perbaikan kode — modul 06 b09). Ini inti nilai laporan: menerjemahkan temuan → aksi konkret. Pemahaman pertahanan (board DevSecOps) membuat remediasi tepat — kamu tahu counter yang benar untuk tiap serangan (modul 09).'
    source: http://www.pentest-standard.org/index.php/Reporting

  - id: a06
    tier: A
    type: text
    objective: evidence
    prompt: Apa beda temuan "confirmed/exploited" dan "potential" dalam laporan, dan kenapa dibedakan?
    answers: ['confirmed = terbukti dieksploitasi (ada bukti); potential = dugaan scanner belum dibuktikan — dibedakan karena bobot/urgensi & kepastiannya berbeda']
    patterns: ['confirmed[^\n]*(terbukti|dibuktikan|bukti|eksploit)', 'potential[^\n]*(dugaan|scanner|belum dibuktikan)', '(bobot|urgensi|kepastian|kredibilitas)[^\n]*(beda|berbeda)']
    tests:
      fail: ['keduanya sama', 'semua temuan pasti', 'tidak perlu dibedakan', 'potential lebih pasti']
    explanation: 'Bedakan dengan jujur (modul 04 a13): **Confirmed/exploited** = kamu **membuktikan** bisa dieksploitasi (ada bukti: shell, data terekstrak) → bobot & urgensi tinggi, actionable. **Potential** = **dugaan** (scanner/versi, belum dibuktikan — bisa false-positive) → perlu investigasi lebih lanjut. Dibedakan karena kepastian & urgensinya beda: "confirmed critical RCE, kami akses seluruh DB" memaksa tindakan segera; "potentially vulnerable" perlu verifikasi. Mencampur keduanya (menyodorkan dugaan scanner sebagai fakta) merusak kredibilitas (laporan penuh false-positive membuat klien kehilangan kepercayaan & mengabaikan laporan). Kejujuran membedakan dugaan dari bukti = integritas pelaporan. Buktikan temuan penting (dalam scope, do no harm) agar laporan kredibel.'
    source: https://owasp.org/www-project-web-security-testing-guide/

  - id: a07
    tier: A
    type: text
    objective: remediation
    prompt: Bagaimana memprioritaskan rekomendasi remediasi dalam laporan?
    answers: ['berbasis risiko — yang berdampak tinggi & mudah dieksploitasi pada aset penting/terekspos didahulukan (low-hanging fruit penyerang = patch pertama)']
    patterns: ['berbasis risiko|risk-?based', '(dampak tinggi|mudah dieksploitasi)[^\n]*(dulu|didahulukan|prioritas)', 'low-?hanging fruit|aset (penting|terekspos)']
    tests:
      fail: ['urutkan abjad', 'acak', 'yang termurah dulu tanpa lihat risiko', 'semua sama prioritas']
    explanation: 'Prioritaskan remediasi **berbasis risiko** (board DevSecOps modul 04/05, modul red 09 a09): yang **berdampak tinggi & mudah dieksploitasi** pada **aset penting/terekspos** didahulukan — karena itu yang penyerang nyata kejar (low-hanging fruit, modul red 09 a14). Mis: "kredensial default + RCE terkonfirmasi di server internet" sebelum "info-leak minor di sistem internal". Beri klien **daftar terurut** (critical → high → medium → low) dengan kontrol berdampak-luas didahulukan (MFA, patch, egress — modul 09 b13). Ini membuat laporan actionable: klien dengan sumber daya terbatas tahu apa dulu. Pentest yang memberi 50 temuan tanpa prioritas membebani klien; yang memberi "5 ini dulu, lalu sisanya" menggerakkan perbaikan. Prioritas = nilai.'
    source: https://owasp.org/www-community/OWASP_Risk_Rating_Methodology

  - id: a08
    tier: A
    type: text
    objective: structure
    prompt: Selain temuan, informasi "meta" apa yang harus ada di laporan pentest?
    answers: ['scope & rules of engagement, metodologi, jendela waktu, batasan/asumsi, dan daftar target yang diuji — konteks agar temuan bisa ditafsirkan']
    patterns: ['(scope|rules of engagement|ruang lingkup)[^\n]*(roe|target|diuji|metodologi|batasan|waktu)', 'metodologi|jendela waktu|batasan|asumsi', '(target|sistem) yang diuji']
    tests:
      fail: ['hanya daftar temuan', 'tidak perlu konteks', 'scope tidak relevan', 'cukup severity']
    explanation: 'Laporan butuh konteks agar temuan bisa ditafsirkan: **scope & RoE** (apa yang diuji/tidak — modul 01; "tidak ada temuan di X" berarti "X tak diuji", bukan "X aman"), **metodologi** (pendekatan, standar yang diikuti — PTES/OWASP), **jendela waktu** (kapan diuji — temuan adalah snapshot saat itu), **batasan/asumsi** (akses yang diberikan, kendala), dan **daftar target/sistem**. Tanpa ini, pembaca bisa salah tafsir (mengira seluruh sistem aman padahal hanya sebagian diuji). Konteks juga melindungi pentester (menunjukkan apa yang dalam/luar scope) & membantu retest (a15). Laporan profesional = temuan + konteks lengkap, bukan sekadar daftar lubang. Transparansi tentang batasan membangun kepercayaan.'
    source: https://csrc.nist.gov/pubs/sp/800/115/final

  - id: a09
    tier: A
    type: text
    objective: remediation
    prompt: Dari temuan Metasploitable (kredensial default, servis usang, SQLi, dll), apa 3 remediasi teratas untuk laporan?
    answers: ['1) ganti kredensial default/lemah + MFA; 2) patch/upgrade servis & kernel usang; 3) perbaiki kode rentan (prepared statement, dll) + least privilege']
    patterns: ['(ganti|hilang)[^\n]*(kredensial|password)[^\n]*(default|lemah)|mfa', '(patch|upgrade)[^\n]*(servis|kernel|usang|versi)', '(prepared statement|perbaiki kode|least privilege|non-?root)']
    tests:
      fail: ['beli satu tool', 'tidak ada prioritas', 'kejar 0-day', 'abaikan default dan patch']
    explanation: '3 remediasi teratas (risk-based, dari apa yang membobol Metasploitable — konsisten dengan modul 09 b03): **(1) Ganti kredensial default/lemah + MFA** (jalur bobol #1, mudah & berdampak). **(2) Patch/upgrade servis & kernel usang** (tutup n-day di servis vsftpd/Samba DAN privesc kernel — menggagalkan banyak jalur). **(3) Perbaiki kode rentan** (prepared statement untuk SQLi, dll) + **least privilege/non-root** (batasi dampak RCE). Dalam laporan, sajikan sebagai daftar terprioritas dengan severity, bukti, dampak bisnis, & langkah konkret. Ini menerjemahkan seluruh engagement red jadi aksi blue yang jelas (purple, modul 09). Klien tahu: lakukan 3 ini dulu untuk dampak terbesar. Bukan "perbaiki semua" (membebani) atau "beli tool" (salah sasaran).'
    source: http://www.pentest-standard.org/index.php/Reporting

  - id: a10
    tier: A
    type: text
    objective: audience
    prompt: Bagaimana cara menulis executive summary agar efektif untuk pimpinan non-teknis?
    answers: ['ringkas, bebas jargon, fokus risiko bisnis & dampak (bukan detail teknis), dengan postur keseluruhan & rekomendasi strategis prioritas']
    patterns: ['(ringkas|singkat)[^\n]*(bebas jargon|tanpa (jargon|teknis))?', '(risiko bisnis|dampak|postur)[^\n]*(bukan|tanpa)[^\n]*(detail teknis|jargon)', '(rekomendasi|prioritas) strategis']
    tests:
      fail: ['penuh jargon teknis', 'detail exploit baris per baris', 'sepanjang mungkin', 'daftar CVE mentah']
    explanation: 'Executive summary untuk pimpinan non-teknis: **ringkas** (1-2 halaman), **bebas jargon** (tanpa "UNION-based SQLi" — pakai "penyerang bisa mengakses seluruh data pelanggan"), fokus **risiko bisnis & dampak** (data bocor, downtime, regulasi — bukan detail teknis exploit), **postur keamanan keseluruhan** (membaik/memburuk, dibanding standar), dan **rekomendasi strategis prioritas** (apa & kenapa, kaitkan ke anggaran/keputusan). Tujuannya: pimpinan memahami urgensi & mendanai perbaikan (modul 09 b08). Detail teknis ada di bagian teknis untuk engineer. Executive summary yang penuh jargon membuat pimpinan tak paham urgensi → perbaikan tak didanai. Terjemahkan teknis → bahasa bisnis. Komunikasi ke audiens yang tepat = pentest yang menggerakkan tindakan.'
    source: https://www.sans.org/white-papers/33343/

  - id: a11
    tier: A
    type: text
    objective: audience
    prompt: Mengapa laporan harus menyesuaikan bahasa & detail ke audiens yang berbeda?
    answers: ['pimpinan butuh risiko bisnis ringkas untuk memutuskan; teknisi butuh detail & reproduksi untuk memperbaiki — satu format tak melayani keduanya']
    patterns: ['pimpinan[^\n]*(risiko bisnis|ringkas|memutuskan)', 'teknisi[^\n]*(detail|reproduksi|memperbaiki)', '(satu format|satu bahasa)[^\n]*(tak|tidak)[^\n]*(keduanya|cukup)']
    tests:
      fail: ['satu format untuk semua', 'audiens tidak berpengaruh', 'semua butuh detail teknis', 'bahasa tidak penting']
    explanation: 'Audiens berbeda butuh info & bahasa berbeda: **pimpinan/manajemen** butuh risiko bisnis ringkas & rekomendasi strategis untuk **memutuskan** (anggaran, prioritas) — jargon teknis menghalangi; **teknisi/developer** butuh detail, bukti, reproduksi, & langkah spesifik untuk **memperbaiki** — ringkasan bisnis tak cukup. Satu format tak melayani keduanya: laporan all-teknis membuat pimpinan tak paham urgensi (perbaikan tak didukung); laporan all-ringkas membuat teknisi tak bisa bertindak. Karena itu struktur dua-bagian (a02): executive summary + technical details. Keterampilan komunikasi ini sering membedakan pentester senior. Memahami SIAPA yang membaca & apa yang mereka butuhkan = laporan yang benar-benar dipakai, bukan diarsipkan.'
    source: https://www.sans.org/white-papers/33343/

  - id: a12
    tier: A
    type: text
    objective: lifecycle
    prompt: Apa itu "retest" setelah pentest, dan mengapa penting?
    answers: ['pengujian ulang temuan setelah klien memperbaikinya, untuk mengonfirmasi perbaikan benar-benar menutup kerentanan (bukan sekadar diklaim)']
    patterns: ['(uji ulang|pengujian ulang|tes ulang)[^\n]*(temuan|perbaikan|setelah diperbaiki)', '(konfirmasi|verifikasi|pastikan)[^\n]*(perbaikan|fix)[^\n]*(benar|berhasil|menutup)', 'retest[^\n]*(perbaikan|verifikasi|ulang|fix|konfirmasi)']
    tests:
      fail: ['retest tidak perlu', 'percaya klaim perbaikan', 'pentest selesai setelah laporan', 'perbaikan selalu berhasil']
    explanation: '**Retest** = menguji ulang temuan **setelah klien memperbaikinya**, untuk mengonfirmasi perbaikan benar-benar menutup kerentanan — bukan sekadar diklaim atau salah diperbaiki (mis. menambal gejala, bukan akar; atau perbaikan bisa di-bypass). Langkah reproduksi di laporan (a04) memungkinkan retest. Penting karena: perbaikan sering tak lengkap/salah (developer bisa memperbaiki sebagian, atau WAF-kan alih-alih fix kode — modul 06 b09), dan klien butuh kepastian risiko benar-benar hilang. Retest menutup lingkaran: temukan → laporkan → perbaiki → **verifikasi**. Ini juga bagian siklus berkelanjutan (modul 09 b09): pentest bukan event sekali, tapi proses. "Sudah kami perbaiki" tanpa retest = asumsi berbahaya. Verifikasi, jangan percaya klaim.'
    source: https://csrc.nist.gov/pubs/sp/800/115/final

  - id: a13
    tier: A
    type: text
    objective: evidence
    prompt: Dalam menyajikan bukti, data sensitif yang ditemukan (mis. password/PII nyata) sebaiknya diperlakukan bagaimana?
    answers: ['disamarkan/redaksi (jangan tampilkan penuh di laporan) — tunjukkan cukup untuk membuktikan tanpa mengekspos data sensitif lebih jauh']
    patterns: ['(samarkan|redaksi|mask|sensor)[^\n]*(password|pii|data sensitif|penuh|lebih jauh|laporan)', '(jangan|tidak)[^\n]*(tampilkan|ekspos)[^\n]*(penuh|lengkap)[^\n]*(data|password|pii)', 'cukup[^\n]*(buktikan|bukti)[^\n]*(tanpa (ekspos|bocor))']
    tests:
      fail: ['tampilkan semua data lengkap', 'sertakan password penuh', 'tidak perlu redaksi', 'bocorkan PII di laporan']
    explanation: 'Data sensitif yang ditemukan (password nyata, PII, data pelanggan) harus **disamarkan/redaksi** di laporan — tampilkan cukup untuk **membuktikan** akses (mis. `S3cr****`, atau "berhasil mengekstrak 10.000 record berisi nama & nomor KTP") tanpa **mengekspos data itu lebih jauh**. Laporan dibaca banyak orang & disimpan — mencantumkan data sensitif penuh justru menciptakan kebocoran baru (ironisnya dari laporan keamanan!). Tool pun menyamarkan otomatis (trivy secret scan → Stripe key di-mask, board DevSecOps modul 11). Prinsip do no harm (modul 01) berlaku pada laporan: buktikan dampak tanpa memperburuk eksposur. Ini juga soal kepatuhan (PII di laporan bisa melanggar regulasi). Bukti yang bertanggung jawab = cukup meyakinkan, tidak berlebihan mengekspos.'
    source: https://owasp.org/www-project-web-security-testing-guide/

  - id: a14
    tier: A
    type: text
    objective: lifecycle
    prompt: Bagaimana laporan pentest terhubung ke siklus DevSecOps berkelanjutan (bukan event sekali)?
    answers: ['temuan → perbaiki akar → kodekan jadi gerbang CI/detection-as-code agar kelas itu tak kembali → retest & pentest berikutnya → berulang (shift-left + purple)']
    patterns: ['temuan[^\n]*(perbaiki|tutup)[^\n]*(akar)?[^\n]*(kodekan|gerbang|ci|detection)', '(kelas|celah)[^\n]*(tak kembali|cegah)', '(retest|pentest berikutnya|berulang|berkelanjutan|siklus)']
    tests:
      fail: ['pentest selesai setelah laporan', 'event sekali setahun', 'tidak terhubung devsecops', 'laporan diarsipkan lalu lupa']
    explanation: 'Laporan bukan akhir tapi masukan ke **siklus DevSecOps berkelanjutan** (board DevSecOps modul 11, modul red 09 b09): temuan → **perbaiki akar** → **kodekan jadi gerbang CI/detection-as-code** agar kelas celah itu tak kembali otomatis (shift-left) → **retest** (a12, verifikasi) → pentest berikutnya menemukan yang baru → berulang. Tiap putaran menaikkan baseline keamanan secara permanen (bukan tambal sekali lalu lupa). Laporan yang diarsipkan & dilupakan = usaha terbuang; laporan yang menggerakkan perbaikan + guardrail = nilai nyata berkelanjutan. Ini menutup board: red menemukan, laporan mengomunikasikan, blue memperbaiki & mengkodekan, siklus berulang. Pentest = foto; DevSecOps = film. Laporan adalah jembatan dari satu foto ke perbaikan berkelanjutan.'
    source: https://owasp.org/www-project-top-10-ci-cd-security-risks/

  - id: a15
    tier: A
    type: text
    objective: structure
    prompt: "Rangkum: apa yang membuat sebuah laporan pentest bernilai bagi klien?"
    answers: ['temuan yang kredibel (bukti) + dampak bisnis jelas + severity berkonteks + remediasi actionable berprioritas + disesuaikan audiens — sehingga mendorong perbaikan yang tepat']
    patterns: ['(bukti|kredibel)[^\n]*(dampak|remediasi|prioritas)', '(remediasi|rekomendasi)[^\n]*(actionable|prioritas|konkret)', '(mendorong|menggerakkan)[^\n]*(perbaikan|tindakan|aksi)']
    tests:
      fail: ['laporan panjang penuh jargon', 'daftar CVE mentah tanpa konteks', 'output tool mentah', 'tidak actionable']
    explanation: 'Laporan bernilai = yang **mendorong perbaikan yang tepat**: temuan **kredibel** (bukti + reproduksi, confirmed vs potential), **dampak bisnis jelas** (bukan jargon — risiko nyata), **severity berkonteks** (CVSS + konteks risiko), **remediasi actionable & berprioritas** (spesifik, akar, risk-based), dan **disesuaikan audiens** (executive summary + technical details). Semua agar klien tahu **apa yang salah, seberapa buruk, apa dulu, dan bagaimana memperbaikinya**. Ini menerjemahkan seluruh engagement teknis (modul 01-09) jadi aksi & nilai bisnis. Laporan yang sekadar menyalin output tool atau daftar CVE tanpa konteks = usaha terbuang. Keterampilan mengomunikasikan temuan sama pentingnya dengan menemukannya — itu yang membedakan pentester profesional & menutup board red-team dengan nilai nyata.'
    source: http://www.pentest-standard.org/index.php/Reporting

  # ---------------------------------------------------------------- Tier B
  - id: b01
    tier: B
    type: text
    objective: structure
    prompt: Sebutkan komponen-komponen standar sebuah laporan pentest lengkap.
    answers: ['executive summary, scope/metodologi, ringkasan temuan (dengan severity), detail tiap temuan (deskripsi+bukti+reproduksi+dampak+remediasi), kesimpulan/rekomendasi strategis, lampiran']
    patterns: ['executive summary', 'scope|metodologi', '(detail|temuan)[^\n]*(bukti|reproduksi|remediasi)', 'rekomendasi|kesimpulan|lampiran']
    tests:
      fail: ['hanya daftar lubang', 'cukup screenshot', 'tidak ada struktur', 'hanya output nmap']
    explanation: 'Laporan pentest lengkap (PTES/standar industri): **Executive Summary** (risiko bisnis ringkas untuk pimpinan), **Scope & Metodologi** (apa diuji, pendekatan, RoE, jendela waktu — a08), **Ringkasan Temuan** (tabel temuan + severity, gambaran cepat), **Detail Tiap Temuan** (deskripsi, severity+CVSS berkonteks, bukti, langkah reproduksi, dampak, **remediasi** spesifik), **Kesimpulan & Rekomendasi Strategis** (postur keseluruhan, prioritas), **Lampiran** (output tool, daftar lengkap, referensi). Struktur ini melayani kedua audiens (a11) & membuat laporan navigable. Template konsisten menghemat waktu & memastikan tak ada yang terlewat. Laporan yang terstruktur baik dibaca & dipakai; yang berantakan diabaikan. Profesionalisme terlihat di struktur.'
    source: http://www.pentest-standard.org/index.php/Reporting

  - id: b02
    tier: B
    type: text
    objective: severity
    prompt: Komponen CVSS base score mencakup apa saja (garis besar)?
    answers: ['exploitability (attack vector, complexity, privileges required, user interaction) dan impact (confidentiality, integrity, availability)']
    patterns: ['(exploitability|eksploitabilitas)[^\n]*(vector|complexity|privilege|interaction)', 'impact[^\n]*(confidentiality|integrity|availability|cia)', '(attack vector|av)[^\n]*(impact|cia)']
    tests:
      fail: ['harga exploit', 'popularitas cve', 'usia kerentanan', 'jumlah baris kode']
    explanation: 'CVSS base score (modul 04 a03) dihitung dari dua kelompok metrik: **Exploitability** — Attack Vector (Network/Adjacent/Local/Physical), Attack Complexity, Privileges Required, User Interaction (seberapa mudah dieksploitasi); dan **Impact** — Confidentiality, Integrity, Availability (CIA — seberapa besar kerusakan). Plus Scope (apakah dampak meluas ke komponen lain). Mis: RCE remote tanpa auth tanpa interaksi + dampak CIA tinggi = ~9.8 (critical). Memahami komponen ini membantu menilai severity konsisten & menjelaskannya di laporan ("critical karena remote, tanpa auth, dampak penuh"). Ada juga Temporal (eksploitasi aktif, patch tersedia) & Environmental (sesuaikan konteks organisasi — a03). Base + konteks = severity yang akurat & defensible.'
    source: https://www.first.org/cvss/

  - id: b03
    tier: B
    type: text
    objective: remediation
    prompt: Untuk tiap temuan, mengapa menyertakan "dampak bisnis" (bukan hanya dampak teknis) penting?
    answers: ['menghubungkan temuan teknis ke konsekuensi yang dipahami & dipedulikan pimpinan (kerugian, data bocor, regulasi, reputasi) → mendorong perbaikan didanai']
    patterns: ['(hubungkan|terjemahkan|menghubungkan)[^\n]*(teknis)[^\n]*(bisnis|konsekuensi)', '(pimpinan|manajemen)[^\n]*(paham|peduli|danai)[^\n]*(risiko|bisnis|konsekuensi|urgensi|perbaikan)', '(kerugian|data bocor|regulasi|reputasi|downtime)']
    tests:
      fail: ['dampak teknis cukup', 'bisnis tidak relevan', 'pimpinan paham jargon', 'tidak perlu konteks bisnis']
    explanation: 'Dampak **teknis** ("RCE di web server") kurang menggerakkan pimpinan; dampak **bisnis** ("penyerang bisa mencuri seluruh database pelanggan → pelanggaran data → denda regulasi + kehilangan kepercayaan + downtime") menghubungkan ke konsekuensi yang mereka **pahami & pedulikan**. Ini membuat perbaikan **didanai & diprioritaskan** (modul 09 b08). Tiap temuan teknis diterjemahkan: "SQLi" → "akses data sensitif"; "servis usang" → "jalan masuk mudah ke sistem kritis". Bahasa bisnis (kerugian finansial, regulasi/kepatuhan, reputasi, operasional) di executive summary & dampak tiap temuan. Pentester yang hanya bicara teknis gagal menggerakkan organisasi; yang menerjemahkan ke risiko bisnis membuat temuannya ditindaklanjuti. Teknis menemukan; bisnis menggerakkan.'
    source: https://www.sans.org/white-papers/33343/

  - id: b04
    tier: B
    type: text
    objective: evidence
    prompt: Apa saja yang membentuk "langkah reproduksi" yang baik untuk sebuah temuan?
    answers: ['langkah demi langkah yang jelas & lengkap (request/perintah persis, parameter, kondisi) sehingga orang lain bisa mengulang & mengonfirmasi temuan secara independen']
    patterns: ['langkah (demi langkah|per langkah)[^\n]*(jelas|lengkap|persis)', '(request|perintah|payload|parameter)[^\n]*(persis|tepat)', '(ulang|reproduksi|independen)[^\n]*(konfirmasi|temuan)']
    tests:
      fail: ['cukup bilang "ada SQLi"', 'tanpa detail', 'hanya screenshot tanpa langkah', 'rahasiakan caranya']
    explanation: 'Langkah reproduksi yang baik: **jelas, lengkap, step-by-step** — request/perintah persis (payload, URL, parameter, header/cookie), kondisi/prasyarat (login sebagai siapa, state), dan hasil yang diharapkan. Cukup detail sehingga **orang lain (developer/retester) bisa mengulang & mengonfirmasi** temuan secara independen — tanpa menebak atau bertanya balik. Contoh: "1. Login sebagai user biasa. 2. Kirim `GET /profile?id=2`. 3. Amati: data user lain tampil (seharusnya 403)." Ini memungkinkan developer memahami & memperbaiki akar, dan retest (a12) memverifikasi fix. Reproduksi yang samar ("ada IDOR di suatu tempat") tak actionable. Dokumentasi sepanjang engagement (modul 01) membuat ini akurat. Reproduksibilitas = kredibilitas + actionability + verifiability.'
    source: https://owasp.org/www-project-web-security-testing-guide/

  - id: b05
    tier: B
    type: text
    objective: audience
    prompt: Seorang eksekutif hanya punya waktu membaca 1 halaman. Apa yang harus disampaikan?
    answers: ['postur risiko keseluruhan, temuan paling kritis & dampak bisnisnya, dan 3-5 rekomendasi prioritas teratas — ringkas, bebas jargon, actionable di level keputusan']
    patterns: ['postur (risiko|keamanan)[^\n]*(keseluruhan)?', '(temuan (kritis|teratas)|dampak bisnis)', '(rekomendasi|prioritas) (teratas|utama)[^\n]*(ringkas|actionable)?']
    tests:
      fail: ['semua detail teknis', 'daftar 50 CVE', 'langkah exploit lengkap', 'jargon sebanyak mungkin']
    explanation: 'Dalam 1 halaman untuk eksekutif: **postur risiko keseluruhan** (seberapa aman/berisiko organisasi sekarang — mis. "ditemukan risiko kritis yang memungkinkan akses penuh ke data pelanggan"), **temuan paling kritis + dampak bisnisnya** (2-3 teratas, bahasa bisnis), dan **3-5 rekomendasi prioritas** (apa dulu). Ringkas, bebas jargon, fokus keputusan (anggaran/prioritas). Eksekutif tak butuh (& tak akan baca) 50 temuan teknis — mereka butuh "seberapa buruk, apa risiko terbesar, apa yang harus kita danai/prioritaskan". Ini intisari executive summary (a10). Kemampuan memadatkan engagement kompleks jadi 1 halaman yang menggerakkan keputusan adalah skill komunikasi tingkat tinggi. Detail lengkap tetap ada di bagian teknis untuk yang perlu.'
    source: https://www.sans.org/white-papers/33343/

  - id: b06
    tier: B
    type: text
    objective: lifecycle
    prompt: Mengapa "tidak ada temuan di area X" TIDAK berarti "area X aman"?
    answers: ['bisa jadi X di luar scope/tak diuji, atau kerentanan ada tapi tak ditemukan (keterbatasan waktu/teknik) — absence of evidence ≠ evidence of absence']
    patterns: ['(luar scope|tak diuji|tidak diuji)', '(kerentanan|celah)[^\n]*(ada)[^\n]*(tak|tidak)[^\n]*(ditemukan|terdeteksi)', '(absence of evidence|tak ditemukan)[^\n]*(bukan|≠)[^\n]*(aman|tidak ada)']
    tests:
      fail: ['tidak ada temuan berarti pasti aman', 'pentest menemukan semua', 'scope tidak relevan', 'X pasti bersih']
    explanation: '"Tidak ada temuan di X" bisa berarti: (1) **X di luar scope/tak diuji** (a08 — laporan harus jelas apa yang diuji); (2) kerentanan **ada tapi tak ditemukan** (keterbatasan waktu, teknik, atau tersembunyi — pentest adalah sampling, bukan jaminan menyeluruh). "Absence of evidence ≠ evidence of absence". Laporan jujur menyatakan ini — tak boleh mengklaim "X aman" dari "tak ada temuan". Penting agar klien tak mendapat rasa aman palsu & memahami pentest adalah snapshot terbatas (a08), bukan sertifikat kekebalan. Ini juga mengapa pertahanan berkelanjutan (DevSecOps) & pentest berulang diperlukan — satu pentest bersih tak menjamin aman selamanya. Kejujuran tentang keterbatasan = integritas profesional & ekspektasi klien yang benar.'
    source: https://csrc.nist.gov/pubs/sp/800/115/final

  - id: b07
    tier: B
    type: text
    objective: remediation
    prompt: Dalam remediasi, bagaimana membedakan solusi "jangka pendek" (mitigasi) dan "jangka panjang" (akar)?
    answers: ['jangka pendek: redam cepat (WAF, rate-limit, nonaktifkan fitur) untuk beli waktu; jangka panjang: perbaiki akar di kode/arsitektur — sajikan keduanya, tekankan akar']
    patterns: ['jangka pendek[^\n]*(redam|mitigasi|waf|cepat|sementara)', 'jangka panjang[^\n]*(akar|kode|arsitektur|permanen)', '(keduanya|sajikan)[^\n]*(akar|permanen)?']
    tests:
      fail: ['hanya solusi sementara', 'hanya mitigasi tanpa akar', 'wab permanen cukup', 'tidak ada perbedaan']
    explanation: 'Remediasi sering berlapis waktu: **jangka pendek (mitigasi)** — redam cepat untuk membeli waktu (WAF untuk SQLi, rate-limit, nonaktifkan fitur rentan, batasi akses) — berguna saat perbaikan akar butuh waktu; **jangka panjang (akar)** — perbaiki penyebab sebenarnya (prepared statement, patch, refactor, hardening). Laporan baik menyajikan **keduanya** tapi **menekankan akar** — dan jelas bahwa mitigasi BUKAN pengganti perbaikan (WAF bisa di-bypass, app tetap rentan — modul 06 b09; board DevSecOps modul 07). Ini realistis (klien butuh opsi cepat + benar) & jujur (tak membiarkan klien mengira WAF = selesai). Mirip respons insiden (modul red 08/DevSecOps 11): redam sekarang, perbaiki akar. Memberi jalur bertahap yang jujur = remediasi yang benar-benar dipakai.'
    source: http://www.pentest-standard.org/index.php/Reporting

  - id: b08
    tier: B
    type: text
    objective: evidence
    prompt: Mengapa menyajikan "attack narrative/chain" (bukan hanya daftar temuan terpisah) memperkuat laporan?
    answers: ['menunjukkan bagaimana temuan-temuan kecil dirangkai jadi kompromi penuh (dampak nyata) — lebih meyakinkan & menjelaskan risiko sebenarnya daripada daftar terpisah']
    patterns: ['(rangkai|chain|gabung|rantai)[^\n]*(temuan|kerentanan)[^\n]*(kompromi|dampak|penuh)', '(temuan kecil|terpisah)[^\n]*(jadi|menjadi)[^\n]*(kompromi|dampak besar)', '(dampak nyata|risiko sebenarnya)[^\n]*(meyakinkan|jelas)']
    tests:
      fail: ['daftar terpisah lebih baik', 'narasi tidak berguna', 'chaining tidak relevan', 'temuan tidak saling terkait']
    explanation: 'Attack narrative/chain menunjukkan **bagaimana temuan dirangkai** jadi kompromi penuh — bukan daftar terpisah. Contoh: "recon menemukan phpMyAdmin → login default → akses DB → ekstrak kredensial → SSH ke server → privesc root → akses seluruh sistem". Ini jauh lebih meyakinkan & menjelaskan **risiko sebenarnya** daripada melihat tiap temuan sendiri (satu "info-leak" + satu "default cred" terlihat minor terpisah, tapi dirantai = bencana — modul red 06 c02/08). Menunjukkan dampak nyata end-to-end (modul 08 b15) menggerakkan pimpinan & menjelaskan kenapa temuan "kecil" pun penting (bisa jadi mata rantai). Memahami serangan sebagai rantai (modul 09) membuatmu menyusun narasi yang kuat. Daftar = data; narasi = cerita yang menggerakkan tindakan.'
    source: http://www.pentest-standard.org/index.php/Reporting

  - id: b09
    tier: B
    type: text
    objective: lifecycle
    prompt: Bagaimana laporan pentest sebaiknya memandu investasi keamanan agar efisien (bukan panic buying)?
    answers: ['prioritaskan perbaikan berbasis risiko & kontrol berdampak-luas (patch, MFA, least priv) yang menutup banyak temuan; bukan beli tool mahal per-temuan']
    patterns: ['(prioritas|fokus)[^\n]*(risiko|dampak)[^\n]*(perbaikan|kontrol)', '(kontrol|perbaikan)[^\n]*(berdampak luas|banyak temuan|mendasar)', '(bukan|tanpa)[^\n]*(beli tool|panic|per-?temuan)']
    tests:
      fail: ['beli tool untuk tiap temuan', 'panic buying', 'investasi acak', 'semakin banyak tool semakin aman']
    explanation: 'Laporan baik memandu investasi **efisien**: prioritaskan perbaikan **berbasis risiko** (a07) & kontrol **berdampak-luas** yang menutup banyak temuan sekaligus (modul 09 b13 — patching tutup banyak n-day, MFA tutup banyak serangan password, least privilege batasi banyak dampak, segmentasi batasi lateral). Ini lebih efisien daripada **panic buying** (beli tool mahal per-temuan, atau "pasang semua produk keamanan") yang sering salah sasaran & boros. Mis: alih-alih beli 5 tool, "terapkan MFA + patching rutin + least privilege" menutup mayoritas temuan. Laporan menerjemahkan temuan → strategi investasi terprioritaskan (bukan daftar belanja). Ini nilai konsultatif pentest: bukan hanya "ini lubangnya" tapi "ini cara paling efisien menutupnya". Risk-based + high-leverage, bukan hype-based.'
    source: https://www.first.org/cvss/

  - id: b10
    tier: B
    type: text
    objective: audience
    prompt: Apa risiko laporan yang terlalu teknis/penuh jargon bagi efektivitas pentest?
    answers: ['pimpinan tak memahami urgensi → perbaikan tak diprioritaskan/didanai; temuan hebat terbuang karena tak dikomunikasikan ke pengambil keputusan']
    patterns: ['pimpinan[^\n]*(tak|tidak)[^\n]*(paham|mengerti)[^\n]*(urgensi|risiko)', '(perbaikan|temuan)[^\n]*(tak|tidak)[^\n]*(diprioritas|didanai|ditindaklanjuti)', '(terbuang|sia-sia)[^\n]*(komunikasi|pengambil keputusan)?']
    tests:
      fail: ['semakin teknis semakin baik', 'jargon menunjukkan keahlian', 'pimpinan harus belajar teknis', 'tidak ada risiko']
    explanation: 'Laporan terlalu teknis/penuh jargon berisiko: **pimpinan tak memahami urgensi** (tenggelam dalam "UNION-based blind SQLi via time-based inference") → perbaikan **tak diprioritaskan/didanai** → temuan hebat **terbuang** karena tak sampai ke pengambil keputusan. Pentester pemula kadang mengira jargon menunjukkan keahlian — justru sebaliknya: keahlian sejati adalah menjelaskan risiko kompleks dengan jelas ke siapa pun. Pimpinan memutuskan anggaran/prioritas dari **pemahaman risiko bisnis**, bukan detail teknis (a10/a11). Jargon di tempat yang salah = komunikasi gagal = pentest tak efektif (temuan tak ditindaklanjuti). Solusi: executive summary bebas jargon + detail teknis terpisah. Komunikasi yang jelas ke audiens yang tepat adalah bagian tak terpisahkan dari nilai pentest.'
    source: https://www.sans.org/white-papers/33343/

  - id: b11
    tier: B
    type: text
    objective: structure
    prompt: Mengapa menyertakan hal yang "sudah benar/aman" (positive findings) juga berguna dalam laporan?
    answers: ['memberi gambaran berimbang, mengakui kontrol yang bekerja (jangan dibongkar), dan menunjukkan postur tak sepenuhnya buruk — kredibilitas & konteks']
    patterns: ['(berimbang|seimbang|balanced)', '(kontrol|pertahanan)[^\n]*(bekerja|benar|baik)[^\n]*(jangan|pertahankan)?', '(postur|gambaran)[^\n]*(tak sepenuhnya buruk|konteks|kredibilitas)']
    tests:
      fail: ['hanya tampilkan yang buruk', 'positive findings tidak berguna', 'laporan harus menakutkan', 'yang aman tidak perlu disebut']
    explanation: 'Menyertakan **positive findings** (hal yang sudah benar/aman) berguna: memberi **gambaran berimbang** (bukan hanya menakut-nakuti), **mengakui kontrol yang bekerja** (agar tim tak membongkarnya saat memperbaiki yang lain — mis. "SSH sudah key-only, pertahankan"), menunjukkan postur **tak sepenuhnya buruk** (morale & konteks), dan menambah **kredibilitas** (pentester objektif, bukan sekadar mencari-cari masalah). Juga membantu prioritas: tahu apa yang sudah kuat vs lemah. Laporan yang hanya negatif bisa membuat tim defensif/putus asa atau tak sengaja merusak kontrol yang baik. Keseimbangan: akui yang bekerja, fokus perbaiki yang lemah. Ini juga sisi purple: validasi bahwa pertahanan tertentu (yang kamu uji sebagai red) memang efektif — umpan balik positif untuk blue.'
    source: http://www.pentest-standard.org/index.php/Reporting

  - id: b12
    tier: B
    type: text
    objective: remediation
    prompt: Bagaimana laporan red-team ini memetakan langsung ke kontrol board DevSecOps sebagai remediasi?
    answers: ['tiap temuan → kontrol DevSecOps spesifik: SQLi→prepared stmt (mod07), default cred→MFA/hardening (mod03/04), servis usang→patch (mod05), RCE root→non-root (mod06), dll']
    patterns: ['(temuan|serangan)[^\n]*(kontrol|modul)[^\n]*(devsecops)?', 'sqli[^\n]*prepared|default cred[^\n]*(mfa|hardening)|servis usang[^\n]*patch|rce[^\n]*non-?root', 'remediasi[^\n]*(devsecops|modul)']
    tests:
      fail: ['tidak ada pemetaan', 'remediasi generik', 'devsecops tidak relevan', 'tiap temuan tanpa solusi']
    explanation: 'Remediasi dalam laporan memetakan tiap temuan red ke **kontrol DevSecOps spesifik** (modul 09 — purple): SQLi/XSS → prepared statement/encoding (board DevSecOps modul 07); kredensial default/lemah → MFA + ganti default (modul 03/04); servis/kernel usang → patching + scan (modul 05); RCE jadi root → non-root + hardening (modul 06); container escape → cap-drop/no-socket (modul 06); reverse shell/exfil → egress deny (modul 01/08); tak ada deteksi → logging + Falco (modul 09); agar tak kembali → gerbang CI (modul 11). Ini membuat remediasi **konkret & teruji** (bukan generik) — kamu tahu persis kontrol yang menutup tiap serangan karena telah mempelajari keduanya. Laporan purple = daftar serangan + peta ke pertahanannya. Inilah puncak nilai board: temuan red → aksi blue yang spesifik, menutup seluruh perjalanan.'
    source: http://www.pentest-standard.org/index.php/Reporting

  - id: b13
    tier: B
    type: text
    objective: lifecycle
    prompt: Apa peran "lessons learned" pasca-engagement bagi tim pentester sendiri (bukan hanya klien)?
    answers: ['evaluasi apa yang berjalan/gagal dalam metodologi & tooling untuk memperbaiki engagement berikutnya; berbagi teknik/pengetahuan dalam tim']
    patterns: ['(evaluasi|tinjau)[^\n]*(metodologi|tooling|proses|teknik)', '(perbaiki|tingkatkan)[^\n]*(engagement|pentest) berikutnya', '(berbagi|share)[^\n]*(teknik|pengetahuan|tim)']
    tests:
      fail: ['tidak perlu evaluasi', 'lessons learned hanya untuk klien', 'tim tidak belajar', 'metodologi statis']
    explanation: 'Lessons learned pasca-engagement untuk tim pentester sendiri: **evaluasi metodologi & tooling** (apa yang efektif/tidak, di mana terjebak, teknik baru yang ditemukan) untuk memperbaiki engagement berikutnya, dan **berbagi pengetahuan** dalam tim (teknik baru, kendala, playbook). Ini membuat tim makin matang (sama seperti blameless postmortem blue, board DevSecOps modul 10 — fokus perbaikan sistemik). Juga memperbarui metodologi/checklist internal agar konsisten & lengkap. Pentest bukan hanya nilai untuk klien tapi juga pembelajaran berkelanjutan tim. Profesi keamanan bergerak cepat — tim yang tak merefleksikan & belajar tertinggal. Dan bagimu pribadi (yang baru belajar): tiap lab/engagement adalah pembelajaran — refleksikan apa yang kamu pelajari (persis yang kamu lakukan dengan board ini). Pertumbuhan berkelanjutan.'
    source: https://www.sans.org/white-papers/33343/

  - id: b14
    tier: B
    type: text
    objective: audience
    prompt: Kapan & bagaimana temuan kritis sebaiknya dikomunikasikan — menunggu laporan akhir atau lebih cepat?
    answers: ['temuan kritis (mis. RCE aktif/breach berlangsung) dikomunikasikan SEGERA ke klien (out-of-band), tidak menunggu laporan akhir — agar bisa ditangani cepat']
    patterns: ['(kritis|critical|serius)[^\n]*(segera|langsung|cepat|out-?of-?band)', '(tidak|jangan)[^\n]*(menunggu|tunggu)[^\n]*(laporan akhir)', '(tangani|respons)[^\n]*(cepat|segera)']
    tests:
      fail: ['selalu tunggu laporan akhir', 'kritis dan minor sama', 'jangan ganggu klien', 'temuan kritis bisa menunggu']
    explanation: 'Temuan **kritis** (RCE aktif yang mudah dieksploitasi, bukti kompromi/breach yang sedang berlangsung, data pelanggan terekspos ke internet) harus dikomunikasikan **SEGERA** ke klien (out-of-band — telepon/email, tak menunggu laporan akhir yang bisa berminggu lagi) — agar bisa ditangani cepat sebelum penyerang nyata memanfaatkannya. RoE (modul 01) biasanya mengatur jalur eskalasi ini. Mis: jika kamu menemukan server bisa di-RCE dari internet tanpa auth, atau tanda sudah ada penyerang lain — jangan tunggu. Temuan rutin masuk laporan akhir; yang kritis/mendesak dieskalasi segera. Ini bagian profesionalisme & do no harm (melindungi klien). Keterlambatan mengomunikasikan temuan kritis bisa seburuk tak menemukannya. Urgensi komunikasi sesuai urgensi temuan.'
    source: http://www.pentest-standard.org/index.php/Reporting

  - id: b15
    tier: B
    type: text
    objective: structure
    prompt: Rangkum perjalanan board red-team ini (modul 01-10) dalam kaitannya dengan DevSecOps-mu.
    answers: ['dari setup/etika → recon → enum → vuln analysis → eksploitasi → web → password → post-ex → pemetaan purple → reporting; semua untuk memahami serangan agar membangun & mengomunikasikan pertahanan (DevSecOps)']
    patterns: ['(setup|etika|recon|enum|eksploitasi|post-?ex|purple|reporting)[^\n]*(recon|enum|eksploit|post|purple|report|pertahanan)', '(memahami|paham)[^\n]*(serangan)[^\n]*(bangun|pertahanan|devsecops)', 'purple team']
    tests:
      fail: ['hanya belajar menyerang', 'tidak terkait devsecops', 'tidak ada perjalanan', 'red terpisah dari blue']
    explanation: 'Perjalanan board red (01-10): **01** setup lab & etika (fondasi + aturan main) → **02** recon/scanning → **03** enumerasi → **04** analisis kerentanan → **05** eksploitasi Metasploit → **06** eksploitasi web → **07** password attacks → **08** post-ex & privesc → **09** pemetaan purple (serangan→pertahanan) → **10** reporting. Tiap modul mengajarkan tahap serangan DAN memetakannya ke pertahanan board DevSecOps. Tujuannya (jawaban pertanyaan awalmu): **memahami cara penyerang bekerja untuk membangun pertahanan yang tepat, berlapis, & terdeteksi** — lalu mengomunikasikannya agar perbaikan terjadi. Ini melengkapi board DevSecOps (blue) jadi satu kesatuan purple. Dan ilmunya transfer ke dunia nyata (pentest berizin, bug bounty, blue team). Kamu kini bisa berpikir seperti penyerang untuk bertahan lebih baik — itu DevSecOps. Selamat, board selesai!'
    source: https://www.sans.org/

  # ---------------------------------------------------------------- Tier C
  - id: c01
    tier: C
    type: scenario
    objective: structure
    prompt: |
      Engagement di Metasploitable selesai. Kamu harus menyusun laporan pentest profesional. Rancang struktur &
      isi utamanya (satu poin per baris).
    checklist:
      - id: exec
        label: Executive summary (risiko bisnis ringkas, bebas jargon, untuk pimpinan)
        required: true
        patterns: ['executive summary', '(risiko bisnis|ringkas|bebas jargon|pimpinan)']
      - id: scope
        label: Scope, metodologi, jendela waktu, batasan (konteks)
        required: true
        patterns: ['scope|metodologi|jendela waktu|batasan|ruang lingkup']
      - id: findings
        label: Detail tiap temuan (deskripsi + severity/CVSS berkonteks + bukti + reproduksi + dampak)
        required: true
        patterns: ['(detail|temuan)[^\n]*(severity|cvss|bukti|reproduksi|dampak)', '(bukti|reproduksi)[^\n]*(temuan)?']
      - id: remediation
        label: Remediasi berprioritas & actionable (akar, bukan gejala) per temuan
        required: true
        patterns: ['remediasi[^\n]*(prioritas|actionable|akar)', '(rekomendasi|perbaikan)[^\n]*(konkret|spesifik|akar)']
      - id: confirmed
        label: Bedakan confirmed vs potential; samarkan data sensitif
        patterns: ['confirmed[^\n]*potential|terbukti[^\n]*dugaan', '(samarkan|redaksi|mask)[^\n]*(data sensitif|pii|password)']
      - id: strategic
        label: Kesimpulan & rekomendasi strategis (postur + prioritas investasi)
        patterns: ['(kesimpulan|rekomendasi strategis)', '(postur|prioritas investasi)']
      - id: no-dump
        label: Tidak sekadar menempel output tool mentah tanpa konteks/analisis
        forbid: true
        patterns: ['^(?![^\n]*(jangan|bukan|tidak|selain))[^\n]*(cukup|hanya)[^\n]*(tempel|salin|copy|output tool)[^\n]*(mentah|tanpa)?']
    pass_score: 0.5
    solution: |
      ```text
      1. EXECUTIVE SUMMARY — risiko bisnis ringkas & bebas jargon untuk pimpinan (postur, risiko terbesar, prioritas).
      2. SCOPE, METODOLOGI, jendela waktu, batasan/asumsi — konteks (apa diuji; "tak diuji" ≠ "aman").
      3. DETAIL TEMUAN — tiap temuan: deskripsi, severity (CVSS + konteks risiko), bukti, langkah reproduksi, dampak bisnis.
      4. REMEDIASI berprioritas & actionable — akar (prepared stmt, patch, MFA, non-root), bukan gejala; risk-based.
      5. Bedakan confirmed (bukti) vs potential (dugaan); samarkan/redaksi data sensitif (password/PII).
      6. KESIMPULAN & rekomendasi strategis — postur keseluruhan + prioritas investasi (kontrol berdampak-luas).
      7. Lampiran (output tool, daftar lengkap) — pendukung, bukan pengganti analisis.
      ```
      Laporan = produk yang menggerakkan perbaikan, bukan tempelan output tool. Dua audiens (eksekutif + teknis),
      temuan kredibel, remediasi terprioritas. Inilah yang mengubah engagement jadi nilai nyata.
    tests:
      pass:
        - |
          executive summary risiko bisnis ringkas bebas jargon untuk pimpinan
          scope metodologi jendela waktu dan batasan sebagai konteks
          detail tiap temuan dengan severity cvss berkonteks bukti reproduksi dan dampak
          remediasi berprioritas dan actionable menyasar akar bukan gejala
          bedakan confirmed vs potential dan samarkan data sensitif pii
          kesimpulan dan rekomendasi strategis postur serta prioritas investasi
          jangan sekadar menempel output tool mentah tanpa analisis
        - |
          exec summary untuk pimpinan, scope dan metodologi, detail temuan bukti reproduksi dampak severity
          remediasi akar terprioritas, confirmed vs potential dan redaksi data sensitif, kesimpulan strategis, bukan tempel output mentah
      fail:
        - |
          cukup tempel output nmap dan metasploit mentah
          tidak perlu executive summary atau remediasi
        - |
          daftar cve tanpa konteks atau prioritas
          tidak usah bedakan confirmed dan potential
        - |
          hanya screenshot tanpa reproduksi atau dampak
          data sensitif tampilkan penuh saja
    source: http://www.pentest-standard.org/index.php/Reporting

  - id: c02
    tier: C
    type: scenario
    objective: remediation
    prompt: |
      Untuk temuan "SQLi terkonfirmasi di login (bisa dump DB) + kredensial default MySQL + servis usang", rancang
      bagian remediasi laporan yang berprioritas & dipetakan ke pertahanan (satu poin per baris).
    checklist:
      - id: prioritize
        label: Urutkan berbasis risiko (confirmed + dampak tinggi + mudah dieksploitasi dulu)
        required: true
        patterns: ['(urut|prioritas)[^\n]*(risiko|dampak|confirmed|mudah)', 'berbasis risiko|risk[- ]?based']
      - id: root
        label: Remediasi akar - SQLi→prepared statement, default→ganti+MFA, usang→patch
        required: true
        patterns: ['prepared statement', '(default|kredensial)[^\n]*(ganti|mfa)', 'patch|upgrade[^\n]*usang']
      - id: shortlong
        label: "Jangka pendek (mitigasi: WAF/batasi akses) + jangka panjang (akar) — tekankan akar"
        patterns: ['jangka pendek[^\n]*(waf|mitigasi|batasi)', 'jangka panjang[^\n]*(akar|kode)', 'tekankan akar']
      - id: layered
        label: Tambahkan pertahanan berlapis (DB least-priv, non-root, hash kuat, deteksi)
        patterns: ['(db|database)[^\n]*(least|hak minimal)', 'non-?root|hash (kuat|bcrypt)|deteksi|least privilege']
      - id: actionable
        label: Spesifik & actionable (developer tahu persis apa dilakukan) + reproduksi untuk retest
        patterns: ['spesifik|actionable|konkret', 'reproduksi|retest']
      - id: no-waf-only
        label: Tidak merekomendasikan WAF/mitigasi sebagai pengganti perbaikan akar
        forbid: true
        patterns: ['^(?![^\n]*(jangan|bukan|tidak|selain|tetap))[^\n]*(cukup|hanya)[^\n]*(waf|mitigasi)[^\n]*(pengganti|cukup|selesai)']
    pass_score: 0.5
    solution: |
      ```text
      1. PRIORITASKAN (risk-based): SQLi terkonfirmasi (dump DB) + default MySQL = critical, dulu; servis usang = high.
      2. REMEDIASI AKAR per temuan:
         - SQLi → prepared statement/parameterized query (board DevSecOps modul 07), spesifik di file/endpoint.
         - Kredensial default MySQL → ganti ke password kuat/unik + MFA bila bisa (modul 03/04).
         - Servis usang → patch/upgrade ke versi didukung (modul 05).
      3. Jangka pendek (mitigasi sambil perbaiki): WAF untuk SQLi, batasi akses DB/phpMyAdmin — TEKANKAN ini bukan pengganti.
      4. Berlapis: DB user hak-minimal (batasi dampak SQLi), non-root, hash password kuat, logging/deteksi (modul 04/06/09).
      5. Spesifik & actionable (developer tahu persis) + sertakan reproduksi agar bisa di-retest (a12).
      ```
      Remediasi = akar (utama) + mitigasi (sementara, jangan jadi pengganti) + berlapis, terprioritas risk-based,
      dipetakan ke kontrol DevSecOps konkret. WAF/mitigasi membeli waktu; perbaikan kode menutup.
    tests:
      pass:
        - |
          urutkan berbasis risiko sqli terkonfirmasi dan default mysql critical dulu lalu servis usang
          remediasi akar sqli prepared statement default ganti password kuat plus mfa dan servis usang di-patch
          jangka pendek mitigasi waf dan batasi akses plus jangka panjang perbaiki akar tekankan akar
          tambahkan pertahanan berlapis db least privilege non root hash kuat dan deteksi
          spesifik dan actionable developer tahu persis plus sertakan reproduksi untuk retest
          jangan rekomendasikan waf atau mitigasi sebagai pengganti perbaikan akar
        - |
          prioritas risk based sqli dan default dulu, remediasi akar prepared statement ganti default mfa patch usang
          mitigasi waf sementara tapi tekankan akar, berlapis db least priv non root hash kuat deteksi, spesifik plus reproduksi, waf bukan pengganti
      fail:
        - |
          cukup pasang waf untuk sqli dan selesai
          default mysql dan servis usang tidak mendesak
        - |
          rekomendasi generik tingkatkan keamanan tanpa langkah
          waf menggantikan perbaikan kode
        - |
          urutkan abjad tanpa prioritas risiko
          tidak perlu akar atau reproduksi
    source: http://www.pentest-standard.org/index.php/Reporting

  - id: c03
    tier: C
    type: scenario
    objective: lifecycle
    prompt: |
      Klien bertanya: "Setelah laporan ini, bagaimana kami memastikan keamanan terus membaik (bukan sekali tes lalu
      lupa)?" Rancang jawaban yang menghubungkan ke siklus DevSecOps berkelanjutan (satu poin per baris).
    checklist:
      - id: fixroot
        label: Perbaiki akar temuan berprioritas (bukan sekadar gejala/mitigasi sementara)
        required: true
        patterns: ['perbaiki[^\n]*(akar|temuan)[^\n]*(prioritas)?', '(bukan|tanpa)[^\n]*(gejala|mitigasi sementara)']
      - id: retest
        label: Retest untuk verifikasi perbaikan benar-benar menutup (bukan diklaim)
        required: true
        patterns: ['retest|uji ulang', '(verifikasi|konfirmasi)[^\n]*(perbaikan|fix|menutup)']
      - id: codify
        label: Kodekan pertahanan jadi gerbang CI/detection-as-code (shift-left) agar kelas tak kembali
        required: true
        patterns: ['(gerbang ci|pipeline|detection-as-code|policy-as-code)', 'shift.?left|kelas[^\n]*(tak kembali|cegah)']
      - id: monitor
        label: Logging/deteksi berkelanjutan + threat model berulang (assume breach)
        patterns: ['(logging|deteksi|monitoring)[^\n]*berkelanjutan|siem', 'threat model[^\n]*(berulang|rutin)|assume breach']
      - id: culture
        label: Budaya & pelatihan (tanggung jawab bersama) + pentest/purple berkala
        patterns: ['(budaya|pelatihan|tanggung jawab bersama)', '(pentest|purple)[^\n]*(berkala|rutin|berulang)']
      - id: no-oneoff
        label: Tidak memperlakukan pentest sebagai event sekali lalu arsipkan & lupa
        forbid: true
        patterns: ['^(?![^\n]*(jangan|bukan|tidak|selain))[^\n]*(cukup|sekali)[^\n]*(tes|pentest)[^\n]*(lalu|setahun|arsip|lupa|selesai)']
    pass_score: 0.5
    solution: |
      ```text
      1. Perbaiki AKAR temuan berprioritas (risk-based) — bukan sekadar gejala/mitigasi sementara.
      2. RETEST untuk verifikasi perbaikan benar-benar menutup kerentanan (bukan sekadar diklaim).
      3. KODEKAN pertahanan jadi gerbang CI (secret/IaC/SCA scan + policy-as-code) + detection-as-code (shift-left,
         board DevSecOps modul 11/09) → kelas celah itu tak kembali otomatis di tiap build.
      4. Logging/deteksi berkelanjutan (SIEM/Falco, modul 09) + threat model berulang (modul 01) — assume breach.
      5. Budaya & pelatihan (tanggung jawab bersama, blameless) + pentest/purple exercise berkala.
      6. Ini siklus: temukan → perbaiki → kodekan → retest → pantau → uji lagi → berulang (makin kuat tiap putaran).
      ```
      Keamanan membaik berkelanjutan bukan dari pentest sekali, tapi dari SIKLUS: perbaiki akar, kodekan jadi guardrail
      permanen, verifikasi, pantau, dan uji ulang berkala. Pentest = foto; DevSecOps = film yang terus membaik.
    tests:
      pass:
        - |
          perbaiki akar temuan berprioritas bukan sekadar gejala atau mitigasi sementara
          retest untuk verifikasi perbaikan benar-benar menutup bukan diklaim
          kodekan pertahanan jadi gerbang ci dan detection-as-code shift left agar kelas tak kembali
          logging dan deteksi berkelanjutan plus threat model berulang assume breach
          budaya dan pelatihan tanggung jawab bersama plus pentest purple berkala
          jangan perlakukan pentest sebagai event sekali lalu arsipkan dan lupa
        - |
          perbaiki akar lalu retest verifikasi, kodekan jadi gerbang ci dan detection as code shift left
          logging berkelanjutan dan threat model berulang, budaya pelatihan dan purple berkala, bukan tes sekali lalu lupa
      fail:
        - |
          cukup pentest sekali setahun lalu arsipkan laporannya
          tidak perlu retest atau gerbang ci
        - |
          perbaiki gejala saja tanpa kodekan atau verifikasi
          keamanan tidak perlu berkelanjutan
        - |
          tes sekali lalu anggap aman selamanya
          tidak usah monitoring atau budaya
    source: https://owasp.org/www-project-top-10-ci-cd-security-risks/
---

# Reporting & Remediasi

Tahap yang membuat pentest **bernilai**: menerjemahkan temuan jadi aksi. Laporan adalah **produk** yang diterima
klien — temuan hebat tak berguna jika tak dikomunikasikan agar bisa diperbaiki. Modul penutup ini menutup board
red-team dengan nilai nyata.

> [!NOTE]
> Modul ini praktik pelaporan standar industri (PTES/OWASP/CVSS/NIST 800-115) — tak perlu lab; merangkum temuan modul
> 01-09. Semua defensif: tujuan laporan adalah mendorong **perbaikan terprioritas**.

## 1. Struktur laporan (dua audiens)

```text
Executive Summary   → pimpinan: risiko bisnis ringkas, bebas jargon, prioritas strategis
Scope & Metodologi  → konteks: apa diuji, RoE, jendela waktu, batasan ("tak diuji" ≠ "aman")
Ringkasan Temuan    → tabel temuan + severity
Detail Tiap Temuan  → teknisi: deskripsi + severity(CVSS+konteks) + BUKTI + REPRODUKSI + dampak + REMEDIASI
Kesimpulan/Strategis→ postur keseluruhan + prioritas investasi
Lampiran            → output tool (pendukung, bukan pengganti analisis)
```

## 2. Severity, bukti, kejujuran

- **Severity** = CVSS (teknis) + **konteks risiko** (aset, eksposur, eksploitasi aktif) — bukan CVSS mentah.
- **Bukti + reproduksi** per temuan → kredibel, bisa dipahami & di-retest.
- **Confirmed** (terbukti, ada bukti) vs **potential** (dugaan scanner) — bedakan jujur.
- **Samarkan data sensitif** (password/PII) — jangan ciptakan kebocoran baru dari laporan.

## 3. Remediasi yang menggerakkan

- **Spesifik, actionable, akar** (bukan gejala): "prepared statement di `login.php`", bukan "perbaiki SQLi".
- **Berprioritas risk-based**: low-hanging fruit berdampak tinggi dulu (modul 09).
- **Jangka pendek (mitigasi) + jangka panjang (akar)** — tekankan akar; mitigasi/WAF bukan pengganti.
- **Dipetakan ke kontrol DevSecOps** (purple, modul 09): tiap serangan → counter spesifik.
- **Dampak bisnis** (bukan hanya teknis) → pimpinan paham & mendanai.

## 4. Siklus berkelanjutan (bukan event sekali)

```text
temukan (red) → laporkan → perbaiki akar (blue) → kodekan jadi gerbang CI/detection-as-code (shift-left)
   → retest (verifikasi) → pantau (deteksi) → pentest/purple berikutnya → berulang (makin kuat)
```

Temuan kritis dieskalasi **segera** (out-of-band), tak menunggu laporan akhir.

## 5. Penutup board

> [!NOTE]
> **Board red-team selesai (01-10).** Perjalanan: setup/etika → recon → enumerasi → analisis kerentanan →
> eksploitasi → web → password → post-ex → pemetaan purple → reporting. Semua untuk **memahami cara penyerang bekerja
> agar membangun, mengomunikasikan, dan terus memperbaiki pertahanan** (DevSecOps). Ilmunya transfer ke dunia nyata:
> pentest berizin, bug bounty, dan blue team. Dipasangkan dengan board DevSecOps (blue), inilah purple team utuh —
> menyerang (di lab, etis, berizin) untuk bertahan lebih baik. Selamat! 🎯

> [!WARNING]
> Semua teknik di board ini HANYA sah pada target milik sendiri atau yang mengizinkan (lab, CTF, bug bounty,
> engagement berkontrak). Garis yang membedakan pentester dari kriminal adalah **izin**, bukan skill. Pakai ilmu ini
> untuk membangun & melindungi.

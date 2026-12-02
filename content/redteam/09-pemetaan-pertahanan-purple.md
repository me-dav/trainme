---
format: 1
id: rt-purple-mapping
course:
  slug: redteam
  title: Red Team (Lab Pentest)
  description: Sisi ofensif dari DevSecOps — metodologi red team dipelajari di lab terisolasi milik sendiri (VirtualBox host-only, Kali Linux + Metasploitable 2) untuk memahami cara penyerang bekerja dan membangun pertahanannya (purple team). Recon, enumerasi, analisis kerentanan, eksploitasi, post-exploitation, dan pelaporan. SEMUA hanya pada target milik sendiri dengan izin; teknik dipetakan ke kontrol pertahanan di board DevSecOps.
title: Pemetaan ke Pertahanan (Purple Team)
summary: "Inti seluruh board: belajar menyerang UNTUK bertahan lebih baik. Modul ini memetakan setiap tahap serangan (recon → enumerasi → eksploitasi → privesc → persistence → exfil) ke kontrol pertahanan & deteksi di board DevSecOps — eksplisit, tahap demi tahap. Plus prinsip pemersatu: defense-in-depth (banyak lapisan), assume breach (cegah + deteksi + respons), least privilege & perkecil blast radius, dan prioritas pertahanan berbasis temuan red. Sintesis dari modul 01-08 red + board DevSecOps blue."
order: 9
version: 1
status: verified
updated: '2026-11-30'
tested_on:
  - 'Modul SINTESIS (tanpa lab baru) — memetakan teknik red (modul 01-08, sebagian diverifikasi di lab) ke kontrol blue board DevSecOps (semua diverifikasi di lab board tersebut)'
  - 'Tiap pemetaan merujuk fakta yang sudah dibuktikan di modulnya masing-masing (red atau DevSecOps blue)'
  - Semua defensif; tujuan board adalah membangun pertahanan dari pemahaman serangan (purple)
objectives:
  - id: killchain
    text: Memetakan tiap tahap Kill Chain/ATT&CK ke pertahanan & deteksinya
  - id: detect
    text: Memahami cara mendeteksi tiap tahap serangan (bukan hanya mencegah)
  - id: layering
    text: Menerapkan defense-in-depth lintas tahap (banyak lapisan)
  - id: prioritize
    text: Memprioritaskan pertahanan dari temuan red (berbasis risiko)
  - id: assumebreach
    text: Menyeimbangkan cegah, deteksi, dan respons (assume breach)
  - id: integrate
    text: Mengintegrasikan pemahaman red ke DevSecOps (kode & budaya)
sources:
  - title: MITRE ATT&CK — taktik & teknik
    url: https://attack.mitre.org/
  - title: Lockheed Martin — Cyber Kill Chain
    url: https://www.lockheedmartin.com/en-us/capabilities/cyber/cyber-kill-chain.html
  - title: NIST CSF — Identify/Protect/Detect/Respond/Recover
    url: https://www.nist.gov/cyberframework
  - title: OWASP — Top 10 & Cheat Sheets
    url: https://owasp.org/
  - title: SANS — Purple Team
    url: https://www.sans.org/
  - title: MITRE D3FEND — countermeasures
    url: https://d3fend.mitre.org/
questions:
  # ---------------------------------------------------------------- Tier A
  - id: a01
    tier: A
    type: text
    objective: killchain
    prompt: Apa inti pendekatan purple team dalam konteks board ini?
    answers: ['menggabungkan pemahaman red (cara menyerang) dengan blue (cara bertahan) sehingga tiap teknik serangan langsung memperkuat pertahanan & deteksi']
    patterns: ['(gabung|satukan|menggabungkan)[^\n]*(red|serang)[^\n]*(blue|pertahan)', '(teknik|serangan|red)[^\n]*(perkuat|memperkuat|informasikan)[^\n]*(pertahanan|deteksi|blue)', 'menyerang untuk bertahan']
    tests:
      fail: ['hanya menyerang', 'hanya bertahan', 'red dan blue terpisah total', 'warna tim tidak penting']
    explanation: 'Purple team menyatukan **red** (cara menyerang) & **blue** (cara bertahan): tiap teknik serangan yang dipelajari langsung dipakai untuk **memperkuat pertahanan & deteksi**. Inilah tujuan seluruh board (yang kamu minta di awal: "tau cara red tim bekerja untuk counternya"). Modul 01-08 menunjukkan serangan; board DevSecOps menunjukkan pertahanan; modul ini **menjembatani keduanya secara eksplisit**. Kamu tak bisa bertahan efektif dari yang tak kamu pahami — dan kamu tak bisa menyerang dengan sadar tanpa tahu apa yang menghentikanmu. Purple = lingkaran umpan balik: serangan menginformasikan pertahanan, pertahanan diuji oleh serangan. Ini esensi DevSecOps.'
    source: https://www.sans.org/

  - id: a02
    tier: A
    type: text
    objective: killchain
    prompt: Tahap recon/scanning (modul 02-03) dilawan blue dengan apa?
    answers: ['reduksi eksposur (tutup port, sembunyikan versi/banner, server_tokens off) + deteksi scanning (lonjakan 404/probe) + segmentasi/firewall']
    patterns: ['(reduksi|kurangi|tutup)[^\n]*(eksposur|port|banner|versi)', '(deteksi)[^\n]*(scan|404|probe|enumeras)', 'segmentasi|firewall|server_tokens']
    tests:
      fail: ['tidak bisa dilawan', 'biarkan semua terbuka', 'recon tak terdeteksi', 'tampilkan versi sejelas mungkin']
    explanation: 'Recon memanfaatkan apa yang terekspos → blue melawannya dengan **reduksi eksposur** (tutup port tak perlu, `server_tokens off`/sembunyikan banner versi — board DevSecOps modul 02, hilangkan petunjuk gratis) + **deteksi scanning** (lonjakan 404 per IP/banyak probe = sinyal, board DevSecOps modul 09, persis lab biru-mu) + **segmentasi/firewall** (port jadi `filtered`, batasi siapa bisa scan — modul 03). Tiap kebocoran yang ditutup membuat recon penyerang kurang informatif, dan tiap probe yang terdeteksi memberi peringatan dini. Recon yang gagal/berisik = serangan tersendat di tahap pertama + blue tahu sedang dibidik. Ini tahap paling awal untuk menang.'
    source: https://attack.mitre.org/

  - id: a03
    tier: A
    type: text
    objective: killchain
    prompt: Eksploitasi web (SQLi/XSS/cmd injection, modul 06) dilawan blue dengan apa (akar + lapisan)?
    answers: ['akar: pisahkan kode dari data (prepared statement, output encoding, API berargumen) + validasi server-side; lapisan: WAF, DB least-priv, headers, deteksi']
    patterns: ['prepared statement|output encoding|api berargumen|pisahkan kode', 'validasi[^\n]*server', '(waf|db (least|hak minimal)|security header)[^\n]*(deteksi|lapisan|least|header|prepared|validasi)']
    tests:
      fail: ['hanya waf', 'tidak bisa dilawan', 'validasi client-side saja', 'tidak ada pertahanan']
    explanation: 'Eksploitasi web (board DevSecOps modul 07, kamu buktikan dari sisi red di modul 06): **akar** = pisahkan kode dari data — prepared statement (SQLi), output encoding (XSS), API berargumen bukan shell (command injection) + validasi **server-side** (klien tak dipercaya). **Lapisan tambahan**: WAF (meredam, bukan pengganti), DB user hak-minimal (batasi dampak SQLi), security headers (CSP/HttpOnly), deteksi (403 WAF/spike 5xx). Satu kelas, banyak lapisan: tiap lapisan menutup/mendeteksi dari sudut berbeda. Kamu melihat SQLi berhasil (red modul 06) → tahu persis mengapa prepared statement menutupnya (data tak pernah jadi kode). Serangan memahamkan pertahanan — itu purple.'
    source: https://owasp.org/

  - id: a04
    tier: A
    type: text
    objective: killchain
    prompt: Eksploitasi servis & container escape dilawan blue dengan apa?
    answers: ['patch servis usang, jalankan non-root + cap-drop + no-new-privileges + read-only (hardening container), dan jangan mount docker.sock/privileged']
    patterns: ['patch[^\n]*(servis|usang)', 'non-?root|cap-drop|no-new-privileges|read-only|hardening', '(jangan|tanpa)[^\n]*(docker\.?sock|privileged)']
    tests:
      fail: ['servis harus root', 'biarkan usang', 'mount docker.sock', 'tidak ada pertahanan']
    explanation: 'Eksploitasi servis (modul 05) & container escape dilawan (board DevSecOps modul 05/06): **patch/upgrade servis usang** (tutup kerentanan — n-day = jalan masuk utama), **jalankan non-root + `--cap-drop ALL` + `no-new-privileges` + `--read-only`** (hardening container — RCE jadi terbatas, bukan root/escape; lab modul 06 buktikan setuid gagal dengan no-new-privileges), dan **jangan mount `docker.sock`/`--privileged`** (jalur escape termudah, lab modul 06: socket → baca /etc/shadow host). Defense-in-depth runtime: kalaupun aplikasi dalam container jebol (modul 06 red), kuasa yang dibatasi mencegahnya jadi penguasaan host. Least privilege mengubah "RCE = game over" jadi "RCE = terkurung".'
    source: https://attack.mitre.org/techniques/T1611/

  - id: a05
    tier: A
    type: text
    objective: killchain
    prompt: Serangan password (brute/spray/crack, modul 07) dilawan blue dengan apa?
    answers: ['MFA (terkuat), lockout + rate-limit + deteksi (online), key-only SSH, hash lambat ber-salt (offline), password kuat/unik, larang bocoran']
    patterns: ['mfa[^\n]*(terkuat|password|cukup|online)|multi-?faktor', 'lockout|rate-?limit|key-?only|fail2ban', 'hash (lambat|ber-?salt|bcrypt|argon2)|password (kuat|unik)']
    tests:
      fail: ['tidak bisa dilawan', 'password pendek cukup', 'tidak perlu mfa', 'biarkan default']
    explanation: 'Serangan password (board DevSecOps modul 03/04, kamu buktikan Hydra+John di red modul 07): **MFA** (pertahanan tunggal terkuat — password bocor/crack tak cukup), **online** dilawan lockout + rate-limit + fail2ban + deteksi spraying (modul 03/08/09), **key-only SSH** (matikan password auth — hilangkan jalur brute, lab modul 03), **offline** dilawan hash lambat ber-salt (bcrypt/argon2 — crack mahal, modul 04), fondasi **password kuat/unik** + larang umum/bocoran. Dua serangan (online/offline), dua lapisan pertahanan, MFA sebagai payung. Kredensial lemah = jalur bobol #1 dunia nyata → menutupnya paling berdampak.'
    source: https://attack.mitre.org/techniques/T1110/

  - id: a06
    tier: A
    type: text
    objective: killchain
    prompt: Privilege escalation & post-exploitation (modul 08) dilawan blue dengan apa?
    answers: ['least privilege & hardening (privesc gagal), FIM & deteksi runtime (persistence/shell terdeteksi), segmentasi (pivot terbatas), egress deny (exfil gagal)']
    patterns: ['least privilege|hardening[^\n]*(privesc|eskalasi)?|minimalkan suid', 'fim|deteksi runtime|falco|auditd', 'segmentasi[^\n]*(pivot|lateral)?|egress[^\n]*deny']
    tests:
      fail: ['tidak bisa dilawan setelah masuk', 'perimeter cukup', 'biarkan root', 'tidak ada deteksi']
    explanation: 'Post-exploitation (board DevSecOps modul 06/09/10): **least privilege + hardening** → privesc gagal (non-root, minimalkan SUID/sudo, no-new-privileges, patch kernel); **FIM + deteksi runtime** (Falco/auditd) → persistence (authorized_keys/cron berubah) & shell/enumerasi masif terdeteksi (modul 09); **segmentasi** → pivot/lateral terbatas (modul 01); **egress deny** → exfil & C2 gagal (modul 01/08); **immutable** → redeploy menghapus persistence (modul 10). Ini kontrol **internal** (assume breach) yang menentukan apakah satu pijakan jadi bencana atau insiden terkurung. Tahap pasca-eksploit adalah di mana defense-in-depth ke dalam (bukan hanya perimeter) membuktikan nilainya.'
    source: https://attack.mitre.org/tactics/TA0004/

  - id: a07
    tier: A
    type: text
    objective: detect
    prompt: Mengapa DETEKSI (bukan hanya pencegahan) wajib ada di tiap tahap serangan?
    answers: ['assume breach — pencegahan pasti ada yang lolos; deteksi di tiap tahap memberi peluang menangkap serangan yang sudah menembus satu lapisan sebelum meluas']
    patterns: ['assume breach|pencegahan[^\n]*(lolos|gagal|jebol)', '(deteksi)[^\n]*(tiap tahap|peluang|tangkap)[^\n]*(serangan|lolos)?', '(sebelum meluas|dini|cepat)']
    tests:
      fail: ['pencegahan sempurna mungkin', 'deteksi tidak perlu', 'cukup cegah saja', 'deteksi hanya di perimeter']
    explanation: 'Assume breach (board DevSecOps modul 01): pencegahan **pasti ada yang lolos** (celah, 0-day, kelalaian). Maka deteksi di **tiap tahap** memberi banyak peluang menangkap serangan yang sudah menembus satu lapisan — sebelum meluas: recon (lonjakan 404), eksploitasi (403 WAF/5xx), pasca-eksploit (shell/koneksi tak terduga via Falco), persistence (FIM), exfil (koneksi keluar). Penyerang harus lolos di SETIAP tahap tanpa terdeteksi; blue cukup menangkap di SATU untuk merespons (modul 10). Inilah kenapa board DevSecOps modul 09 (deteksi) sama pentingnya dengan 02-08 (pencegahan). Pencegahan mengurangi peluang; deteksi menangkap yang lolos. Keduanya, bukan salah satu.'
    source: https://www.nist.gov/cyberframework

  - id: a08
    tier: A
    type: text
    objective: layering
    prompt: Apa inti "defense-in-depth" yang terbukti sepanjang board ini?
    answers: ['banyak lapisan kontrol independen di tiap tahap; penyerang harus menembus semua, blue cukup menang/mendeteksi di satu']
    patterns: ['(banyak|beberapa) lapisan[^\n]*(independen|kontrol|tahap)?', '(penyerang|attacker)[^\n]*(menembus|tembus|lolos)[^\n]*(semua|setiap)', '(satu lapisan|blue)[^\n]*(cukup|menang|tangkap|deteksi)']
    tests:
      fail: ['satu kontrol cukup', 'satu lapisan terbaik', 'tidak perlu berlapis', 'satu firewall melindungi semua']
    explanation: 'Defense-in-depth = **banyak lapisan kontrol independen** di tiap tahap. Terbukti sepanjang board: SQLi dilawan prepared statement + DB least-priv + WAF + deteksi (4 lapisan, satu kelas); container escape dilawan non-root + cap-drop + no-new-priv + no-socket + seccomp; password dilawan MFA + lockout + key-only + hash kuat. Dan lintas tahap: recon→eksploit→escape→privesc→persist→exfil, tiap tahap punya pertahanan DAN deteksi. Konsekuensinya: **penyerang harus menembus SEMUA lapisan di SEMUA tahap tanpa terdeteksi**; blue cukup **menang/mendeteksi di satu titik**. Tak ada kontrol tunggal sempurna (semua bisa di-bypass) — berlapis memberi blue banyak kesempatan. Ini benang merah board DevSecOps.'
    source: https://www.cisecurity.org/controls

  - id: a09
    tier: A
    type: text
    objective: prioritize
    prompt: Bagaimana temuan red-team seharusnya memandu prioritas pertahanan blue?
    answers: ['tutup dulu yang terbukti/mudah dieksploitasi & berdampak tinggi (low-hanging fruit penyerang) pada aset penting/terekspos — berbasis risiko, bukan tambal acak']
    patterns: ['(tutup|tambal|perbaiki)[^\n]*(dulu|prioritas)[^\n]*(terbukti|mudah|dampak tinggi)', 'low-?hanging fruit', '(berbasis risiko|aset (penting|terekspos))']
    tests:
      fail: ['tambal acak', 'red dan blue tidak terkait', 'tambal tersulit dulu', 'prioritas tidak penting']
    explanation: 'Temuan red = daftar prioritas blue (board DevSecOps modul 04/05/11). Yang paling **mudah & berdampak** dieksploitasi penyerang — low-hanging fruit (kredensial default, exploit matang, misconfig fatal, CVE critical di aset terekspos) — ditutup **lebih dulu**, karena itu yang akan dipakai menyerang. Red membuktikan "ini jalan masuk nyata & termudah"; blue menutupnya sesuai urutan itu. Ini manajemen kerentanan **berbasis risiko** (dampak × kemudahan × eksposur × eksploitasi aktif), bukan "tambal semua sekaligus" (mustahil) atau acak. Pentest yang baik memberi klien daftar prioritas jelas (modul 10), bukan ratusan temuan tak terurut. Red mengarahkan ke mana blue harus fokus dulu.'
    source: https://www.first.org/cvss/

  - id: a10
    tier: A
    type: text
    objective: assumebreach
    prompt: Rangkum hubungan cegah–deteksi–respons sebagai siklus pertahanan lengkap.
    answers: ['cegah mengurangi peluang kompromi; deteksi menangkap yang lolos; respons menangani & memulihkan — assume breach butuh ketiganya, bukan hanya cegah']
    patterns: ['cegah[^\n]*(kurangi|peluang)', 'deteksi[^\n]*(tangkap|lolos)', 'respons[^\n]*(tangani|pulih|recover)']
    tests:
      fail: ['cukup cegah', 'cukup deteksi', 'respons tidak perlu', 'salah satu saja cukup']
    explanation: 'Siklus pertahanan lengkap (NIST CSF + board DevSecOps): **Cegah** (modul 02-08 — kurangi peluang kompromi: hardening, web security, patch, least privilege), **Deteksi** (modul 09 — tangkap yang lolos: logging terpusat, metrik, Falco), **Respons** (modul 10 — tangani & pulihkan: containment, eradication, recovery). Assume breach butuh **ketiganya**: cegah tak sempurna → deteksi menangkap → respons membatasi & memulihkan. Deteksi tanpa respons = menonton diri dibobol; respons tanpa deteksi = tak tahu kapan bertindak; cegah saja = buta setelah jebol. Board red menunjukkan apa yang harus dicegah, dideteksi, dan direspons di tiap tahap. Pertahanan bukan tembok statis tapi siklus hidup.'
    source: https://www.nist.gov/cyberframework

  - id: a11
    tier: A
    type: text
    objective: integrate
    prompt: Bagaimana pemahaman red-team ini diintegrasikan ke DevSecOps agar bertahan lama (bukan sekali tes)?
    answers: ['kodekan jadi gerbang pipeline (scan/policy), detection-as-code, dan threat model berulang + budaya; sehingga ditegakkan otomatis di tiap build, bukan bergantung ingatan']
    patterns: ['(kodekan|gerbang pipeline|scan|policy|detection-as-code)[^\n]*(otomat|build|ci)?', 'threat model[^\n]*(berulang|rutin)', '(budaya|otomatis|konsisten)[^\n]*(bukan|tanpa)[^\n]*(ingatan|manual|sekali)']
    tests:
      fail: ['cukup tes sekali setahun', 'ingatan manusia cukup', 'tidak perlu otomasi', 'red dan devsecops terpisah']
    explanation: 'Pengetahuan red bertahan lama hanya jika diintegrasikan ke DevSecOps (board DevSecOps modul 11): **kodekan jadi gerbang pipeline** (secret/IaC/SCA scan + policy-as-code yang menegakkan "jangan root/jangan default/patch" otomatis), **detection-as-code** (aturan Falco/Sigma di version control, modul 09), **threat model berulang** (modul 01 — fitur/ancaman berubah), dan **budaya** (pelatihan, tanggung jawab bersama). Sehingga pelajaran serangan ditegakkan di **setiap** build, pada **setiap** kontributor — bukan bergantung ingatan atau "tes tahunan". Pentest sekali = foto sesaat; DevSecOps = pertahanan berkelanjutan. Red menemukan celah, DevSecOps memastikan celah kelas itu tak kembali. Shift-left mengubah temuan jadi guardrail permanen.'
    source: https://owasp.org/www-project-top-10-ci-cd-security-risks/

  - id: a12
    tier: A
    type: text
    objective: detect
    prompt: Fase mana dari serangan yang paling "berisik" dan jadi peluang deteksi terbaik bagi blue?
    answers: ['recon/enumerasi (banyak probe/404) dan pasca-eksploit (shell di servis, enumerasi privesc masif, koneksi keluar) — keduanya menghasilkan jejak khas']
    patterns: ['recon|enumeras[^\n]*(berisik|probe|404|jejak)', '(pasca|post)[^\n]*(eksploit|ex)[^\n]*(shell|enumeras|koneksi|berisik)', 'jejak khas|banyak (probe|request|akses)']
    tests:
      fail: ['serangan tak pernah berisik', 'tidak ada peluang deteksi', 'exfiltrasi senyap sempurna', 'tidak ada jejak']
    explanation: 'Dua fase paling berisik = peluang deteksi terbaik: **recon/enumerasi** (banyak probe/scan, lonjakan 404 per IP, query SMB/SNMP — board DevSecOps modul 09, lab biru-mu) dan **pasca-eksploit** (shell di-spawn servis yang seharusnya tak pernah, enumerasi privesc masif/linpeas menyentuh ratusan file, baca /etc/shadow, koneksi keluar ke C2 — Falco/auditd, modul 09 b06/b09). Keduanya menghasilkan **jejak khas** yang menonjol dari aktivitas normal. Exfil juga (koneksi keluar tak biasa). Blue memfokuskan deteksi di sini karena sinyal paling kuat. Red yang sadar memperlambat/menyamar — tapi senyap sempurna tak ada. Memahami "di mana serangan paling terlihat" mengarahkan di mana blue menaruh sensor.'
    source: https://attack.mitre.org/

  - id: a13
    tier: A
    type: text
    objective: layering
    prompt: "Benang merah pertahanan yang berulang di SETIAP modul: sebutkan prinsip tunggalnya."
    answers: ['jangan percaya satu hal apa pun — berlapis (tak ada kontrol tunggal), least privilege (perkecil blast radius), jangan percaya input, assume breach']
    patterns: ['(jangan|tak) percaya[^\n]*(satu|input|tunggal)', 'berlapis|defense.?in.?depth|least privilege|blast radius|assume breach']
    tests:
      fail: ['satu kontrol ajaib', 'percaya semua input', 'tidak ada prinsip', 'satu produk keamanan']
    explanation: 'Benang merah board: **jangan percaya satu hal apa pun**. Bukan satu kontrol (defense-in-depth/berlapis — a08), bukan input/klien (validasi/encoding/prepared statement — modul 06/07), bukan satu komponen (least privilege + perkecil blast radius + assume breach), bukan ingatan manusia (otomasikan sebagai kode — a11). Dari recon sampai exfil, tiap pertahanan adalah penerapan prinsip ini pada lapisan berbeda: kurangi kepercayaan, perkecil hak, tambah lapisan, deteksi yang lolos, konsistenkan via kode. Memahami serangan (red) menunjukkan MENGAPA prinsip ini perlu; membangun pertahanan (blue) menerapkannya. Itu esensi berpikir seperti blue team yang memahami red — tujuan akhir board ini.'
    source: https://attack.mitre.org/

  - id: a14
    tier: A
    type: text
    objective: prioritize
    prompt: Mengapa menutup "low-hanging fruit" (kredensial default, patch, misconfig) lebih berdampak daripada mengejar ancaman eksotis?
    answers: ['itulah yang penyerang nyata pakai (jalur bobol #1 = n-day & kredensial lemah), bukan 0-day canggih; menutupnya menggagalkan sebagian besar serangan']
    patterns: ['(penyerang nyata|dunia nyata|mayoritas)[^\n]*(pakai|gunakan)[^\n]*(default|n-?day|kredensial lemah|misconfig)', '(bukan|jarang)[^\n]*(0-?day|eksotis|canggih)', '(menggagalkan|menutup)[^\n]*(sebagian besar|mayoritas)']
    tests:
      fail: ['ancaman eksotis lebih penting', '0-day paling umum', 'low-hanging fruit tidak relevan', 'tambal yang canggih dulu']
    explanation: 'Low-hanging fruit = yang penyerang **nyata** pakai: kredensial default/lemah, n-day yang tak ditambal, misconfig (board red: Metasploitable jebol lewat ini, bukan 0-day). Mayoritas breach dunia nyata bukan 0-day canggih — jadi menutup low-hanging fruit (ganti default, patch rutin, benahi misconfig, MFA) **menggagalkan sebagian besar serangan** dengan usaha relatif kecil. Mengejar ancaman eksotis (APT, 0-day) sambil membiarkan `admin:admin` & servis usang = salah prioritas. Pelajaran purple terbesar (board DevSecOps modul 04/05): pertahanan paling berdampak sering "membosankan" — patch, least privilege, MFA, hilangkan default. Red membuktikan jalur termudah; blue menutupnya dulu. Risk-based, bukan hype-based.'
    source: https://www.first.org/cvss/

  - id: a15
    tier: A
    type: text
    objective: integrate
    prompt: Secara ringkas, apa jawaban atas pertanyaan "belajar red team untuk apa?" dalam konteks DevSecOps-mu?
    answers: ['untuk membangun pertahanan yang tepat sasaran & berlapis — memahami cara penyerang bekerja agar bisa mendeteksi & menutup jalur mereka secara efektif (bukan menebak)']
    patterns: ['(bangun|membangun|membuat)[^\n]*(pertahanan|counter|defense)[^\n]*(tepat sasaran|efektif|berlapis)', '(paham|memahami)[^\n]*(penyerang|serangan)[^\n]*(deteksi|tutup|counter)', 'bukan menebak|berpikir seperti penyerang']
    tests:
      fail: ['untuk menyerang orang', 'tanpa tujuan', 'hanya iseng', 'menggantikan pertahanan']
    explanation: 'Jawabannya (persis yang kamu minta di awal board): belajar red team **untuk membangun pertahanan yang tepat sasaran & berlapis**. Kamu tak bisa bertahan efektif dari yang tak kamu pahami — memahami cara penyerang recon, mengeksploitasi, eskalasi, dan bertahan membuatmu tahu **persis** kontrol mana yang menghentikan mereka (bukan menebak/menumpuk tool acak). Setiap modul red ini ditutup dengan pemetaan ke pertahanan DevSecOps; modul ini merangkumnya. Dalam karier DevSecOps-mu: pemahaman red membuat pertahananmu terprioritaskan (risk-based), deteksimu tepat (tahu jejak serangan), dan desainmu tahan (assume breach). Menyerang (di lab, etis) untuk bertahan lebih baik — itu DevSecOps. Dan ilmunya transfer langsung ke pekerjaan nyata (pentest berizin, bug bounty, blue team).'
    source: https://www.sans.org/

  # ---------------------------------------------------------------- Tier B
  - id: b01
    tier: B
    type: text
    objective: killchain
    prompt: Buat peta ringkas Kill Chain lengkap (recon→exfil) ke pertahanan utamanya, satu per tahap.
    answers: ['recon→reduksi eksposur/deteksi scan; eksploit→web controls+WAF/patch+non-root; privesc→hardening+least priv; persistence→FIM+immutable; exfil→egress deny+monitoring']
    patterns: ['recon[^\n]*(eksposur|scan|02)', '(eksploit|web)[^\n]*(prepared|waf|patch|non-?root|07|05)', '(privesc|escape)[^\n]*(hardening|least priv|06)', '(persistence|exfil)[^\n]*(fim|immutable|egress|monitoring|09|01)']
    tests:
      fail: ['satu pertahanan untuk semua tahap', 'tidak bisa dipetakan', 'hanya perimeter', 'tahapan tidak relevan']
    explanation: 'Peta Kill Chain → pertahanan (defense-in-depth sepanjang tahap, inti board): **Recon** → reduksi eksposur + deteksi scan (DevSecOps 02/09). **Eksploit web/servis** → prepared stmt/encoding/WAF (07) + patch + non-root (05/06). **Escape/privesc** → hardening cap-drop/no-new-priv + least privilege (06). **Persistence** → FIM + read-only + immutable redeploy (09/06/10). **Lateral/pivot** → segmentasi (01). **Exfil** → egress deny + monitoring koneksi keluar (01/09). Tiap tahap: pertahanan + titik deteksi. Penyerang harus menang di semua; blue cukup di satu. Ini ringkasan operasional seluruh board — peta yang kamu pakai untuk mendesain pertahanan sistem nyata dari pemahaman serangan.'
    source: https://www.lockheedmartin.com/en-us/capabilities/cyber/cyber-kill-chain.html

  - id: b02
    tier: B
    type: text
    objective: detect
    prompt: Bagaimana korelasi lintas-sumber (SIEM) mengubah beberapa sinyal kecil tiap tahap menjadi satu deteksi insiden kuat?
    answers: ['menggabungkan sinyal dari tahap berbeda (scan 404 + 403 WAF + login gagal + shell/koneksi aneh) dari sumber sama → satu insiden terkoordinasi, bukan anomali terpisah']
    patterns: ['(gabung|korelasi|satukan)[^\n]*(sinyal|sumber|tahap)', '(scan|404|403 waf|login gagal|shell|koneksi)[^\n]*(satu insiden|terkoordinasi)', 'siem']
    tests:
      fail: ['satu sumber cukup', 'korelasi tidak berguna', 'sinyal tidak bisa digabung', 'tiap tahap terpisah']
    explanation: 'Tiap tahap serangan menghasilkan sinyal yang mungkin kecil sendiri-sendiri — tapi **korelasi lintas-sumber** (SIEM, board DevSecOps modul 09) menggabungkannya: lonjakan 404 (recon) + 403 WAF (eksploit) + login gagal (brute) + shell/koneksi keluar aneh (pasca-ex) **dari IP/rentang & jendela waktu yang sama** = satu **insiden terkoordinasi**, bukan empat anomali terpisah yang mudah diabaikan. Ini kekuatan memahami serangan sebagai **rangkaian tahap** (Kill Chain): blue yang tahu urutan serangan bisa mengkorelasikan sinyal antar-tahap untuk deteksi kuat & dini. Purple: pemahaman red tentang alur serangan langsung meningkatkan kualitas deteksi blue. Korelasi mengubah noise jadi cerita.'
    source: https://attack.mitre.org/

  - id: b03
    tier: B
    type: text
    objective: prioritize
    prompt: Dari engagement di Metasploitable, susun 3 rekomendasi pertahanan paling berdampak secara berurutan.
    answers: ['1) hilangkan kredensial default/lemah + MFA; 2) patch/upgrade servis & kernel usang; 3) least privilege + hardening (non-root, minimalkan SUID, segmentasi)']
    patterns: ['(kredensial default|password lemah|mfa)', 'patch[^\n]*(servis|kernel|usang)', 'least privilege|non-?root|hardening|minimalkan suid|segmentasi']
    tests:
      fail: ['beli satu tool mahal', 'kejar 0-day', 'tidak ada prioritas', 'abaikan default dan patch']
    explanation: '3 rekomendasi paling berdampak (berbasis apa yang membobol Metasploitable — risk-based, board DevSecOps): **(1) Hilangkan kredensial default/lemah + MFA** (jalur bobol #1 — msfadmin:msfadmin, phpMyAdmin kosong; modul 03/04). **(2) Patch/upgrade servis & kernel usang** (vsftpd 2.3.4, Samba, kernel 2.6 → tutup n-day di servis & privesc; modul 05). **(3) Least privilege + hardening** (non-root → RCE tak langsung root, minimalkan SUID → privesc gagal, segmentasi → pivot terbatas; modul 06). Ketiganya menutup jalur yang red buktikan termudah & paling berdampak — menggagalkan sebagian besar serangan. Ini cara temuan red (a09) jadi daftar aksi blue terprioritaskan untuk laporan (modul 10). Berdampak, bukan sekadar banyak.'
    source: https://www.first.org/cvss/

  - id: b04
    tier: B
    type: text
    objective: assumebreach
    prompt: Jelaskan bagaimana "perkecil blast radius" membuat kontrol internal sama pentingnya dengan perimeter.
    answers: ['karena perimeter pasti ada yang jebol (assume breach), kontrol internal (least privilege, segmentasi, non-root) membatasi kerusakan satu kompromi agar tak menyebar — menentukan dampak akhir']
    patterns: ['perimeter[^\n]*(pasti|akan)[^\n]*(jebol|lolos)', '(internal|least privilege|segmentasi|non-?root)[^\n]*(batasi|perkecil)[^\n]*(kerusakan|dampak|blast)', 'tidak menyebar|terkurung']
    tests:
      fail: ['perimeter cukup', 'internal tidak penting', 'blast radius tidak relevan', 'satu kompromi selalu total']
    explanation: 'Assume breach: perimeter **pasti ada yang jebol** (modul red membuktikan betapa mudah pijakan awal didapat). Maka **perkecil blast radius** lewat kontrol internal: **least privilege** (komponen jebol punya sedikit hak), **segmentasi** (tak bisa menjangkau yang lain — pivot gagal), **non-root** (RCE terbatas), **egress deny** (exfil gagal), kredensial unik (reuse mati). Ini mengubah "satu jebol = semua jatuh" jadi "satu jebol = satu terkurung". Kontrol internal menentukan **dampak akhir** sebuah kompromi — sama pentingnya dengan perimeter yang mencegah kompromi awal. Board red (privesc→pivot→exfil) menunjukkan apa yang terjadi TANPA kontrol internal; board DevSecOps membangunnya. Pertahanan modern = tembok (perimeter) + kompartemen (internal).'
    source: https://cloud.google.com/docs/security/beyondprod

  - id: b05
    tier: B
    type: text
    objective: integrate
    prompt: Bagaimana "assumption of breach" mengubah cara mendesain arsitektur sistem (bukan hanya menambah kontrol)?
    answers: ['desain dengan asumsi tiap komponen bisa jebol: segmentasi/zero-trust, least privilege default, identitas terverifikasi tiap hop, immutable & ephemeral, deteksi menyeluruh — bukan satu perimeter tepercaya']
    patterns: ['(desain|rancang|arsitektur)[^\n]*(asumsi|anggap)[^\n]*(jebol|kompromi)', 'zero-?trust|segmentasi|least privilege default|identitas[^\n]*tiap|immutable', '(bukan|tanpa)[^\n]*(satu perimeter|perimeter tepercaya)']
    tests:
      fail: ['cukup tambah kontrol di perimeter', 'arsitektur tidak berubah', 'satu zona tepercaya cukup', 'desain tidak relevan']
    explanation: 'Assume breach bukan sekadar "tambah kontrol" tapi mengubah **desain arsitektur** (board DevSecOps/BeyondProd): asumsikan tiap komponen bisa jebol → **zero-trust/segmentasi** (tak ada zona "dalam" yang otomatis tepercaya — tiap permintaan diverifikasi), **least privilege default** (tiap layanan hak minimal), **identitas terverifikasi tiap hop** (bukan "sudah di jaringan internal = tepercaya"), **immutable & ephemeral** (redeploy menghapus persistence, modul 06/10), **deteksi menyeluruh** (bukan hanya perimeter). Modul red menunjukkan mengapa "perimeter tepercaya + dalam bebas" berbahaya (sekali masuk, pivot bebas). Arsitektur modern memperlakukan setiap batas seolah bisa dilanggar. Red membuktikan asumsi lama (perimeter) gagal; blue mendesain ulang di sekitar assume breach.'
    source: https://cloud.google.com/docs/security/beyondprod

  - id: b06
    tier: B
    type: text
    objective: detect
    prompt: Apa itu MITRE ATT&CK, dan bagaimana ia menyatukan kerja red & blue dalam purple team?
    answers: ['katalog taktik & teknik serangan nyata; red memakainya untuk merencanakan/melaporkan teknik, blue untuk memetakan cakupan deteksi & pertahanan ke tiap teknik — bahasa bersama']
    patterns: ['(katalog|kerangka)[^\n]*(taktik|teknik)[^\n]*(serangan|nyata|adversary)', 'red[^\n]*(rencana|lapor|teknik)[^\n]*blue[^\n]*(deteksi|pertahanan|cakupan)|bahasa bersama', 'petakan[^\n]*(deteksi|cakupan)[^\n]*teknik']
    tests:
      fail: ['hanya untuk red', 'hanya untuk blue', 'tidak menyatukan', 'att&ck tidak relevan']
    explanation: 'MITRE ATT&CK (board DevSecOps modul 09) adalah katalog **taktik & teknik serangan nyata** (TA/T IDs) dari pengamatan adversary. Ia **bahasa bersama** purple: **red** memakainya untuk merencanakan serangan terstruktur & melaporkan teknik dengan ID (T1110 brute, T1611 escape, T1190 exploit web) — kamu lihat referensi ATT&CK di tiap modul red. **Blue** memakainya untuk memetakan **cakupan deteksi & pertahanan**: "teknik T1110 — apakah kita punya deteksi & mitigasinya?" (gap analysis). Pelengkapnya MITRE **D3FEND** (katalog countermeasure). Purple team memakai ATT&CK untuk menguji & menutup celah deteksi secara sistematis: red menjalankan teknik, blue memverifikasi tertangkap, gap ditutup. Satu kerangka, dua sisi, satu tujuan: cakupan pertahanan menyeluruh.'
    source: https://attack.mitre.org/

  - id: b07
    tier: B
    type: text
    objective: layering
    prompt: Beri contoh satu serangan yang digagalkan di BANYAK titik oleh pertahanan berlapis (chaining defense).
    answers: ['web RCE → reverse shell: WAF/prepared stmt (blokir eksploit) + non-root (RCE terbatas) + egress deny (reverse shell gagal) + Falco (shell terdeteksi) + patch — beberapa lapisan masing-masing bisa menggagalkan']
    patterns: ['(rce|web|sqli|exploit)[^\n]*(waf|prepared|non-?root|egress|falco|patch)', '(beberapa|banyak|tiap) lapisan[^\n]*(gagalkan|blokir|tangkap)', 'reverse shell[^\n]*(egress|gagal)']
    tests:
      fail: ['hanya satu lapisan menggagalkan', 'tidak ada chaining', 'satu kontrol saja', 'tidak bisa dipetakan']
    explanation: 'Contoh: **web RCE → reverse shell** digagalkan di banyak titik (defense-in-depth): **prepared stmt/encoding/WAF** (blokir eksploit awal — modul 07), **patch** (kerentanan tak ada), **non-root** (RCE hanya user terbatas — modul 06), **egress deny** (reverse shell tak bisa menelepon pulang — modul 01/08, mungkin kontrol paling menentukan), **Falco/auditd** (shell di servis terdeteksi — modul 09), **segmentasi** (pivot terbatas). Penyerang harus mengalahkan **semua**; blue cukup satu lapisan bertahan untuk menggagalkan, atau satu sensor untuk mendeteksi. Inilah "chaining defense" melawan "chaining attack" (modul red 06 c02). Memahami rantai serangan (red) memungkinkan menaruh pertahanan di tiap mata rantai (blue). Satu serangan, banyak peluang gagal bagi penyerang.'
    source: https://attack.mitre.org/

  - id: b08
    tier: B
    type: text
    objective: prioritize
    prompt: Mengapa "membuktikan dampak" dari red-team membantu blue mendapat dukungan/anggaran untuk pertahanan?
    answers: ['bukti konkret (data X bisa diakses, sistem Y dikuasai) menunjukkan risiko bisnis nyata → manajemen memahami & mendanai perbaikan; daftar CVE abstrak kurang menggerakkan']
    patterns: ['bukti konkret|dampak (nyata|konkret)[^\n]*(risiko bisnis|manajemen)', '(manajemen|pimpinan)[^\n]*(paham|dukung|danai|anggaran)', '(cve abstrak|daftar temuan)[^\n]*(kurang|tidak)[^\n]*(menggerakkan|berdampak)']
    tests:
      fail: ['daftar cve cukup', 'manajemen tidak peduli bukti', 'anggaran tidak terkait', 'bukti tidak membantu']
    explanation: 'Red-team yang **membuktikan dampak** (modul 08 b15, 10) — "lewat SQLi → akses seluruh DB pelanggan → privesc root → kuasai sistem" — menunjukkan **risiko bisnis nyata & konkret**, bukan abstraksi teknis. Ini membantu blue mendapat **dukungan & anggaran**: manajemen yang melihat "semua data pelanggan bisa dicuri" memahami urgensi & mendanai perbaikan; "CVE-XXXX ada" mudah ditunda. Purple yang efektif menerjemahkan temuan teknis → bahasa risiko bisnis (modul 10 executive summary). Jadi nilai red bukan hanya menemukan celah, tapi **mengartikulasikan konsekuensi** sehingga pertahanan (yang butuh sumber daya) diprioritaskan organisasi. Red membuktikan "ini bisa terjadi & seberapa buruk"; blue memakai itu untuk membenarkan investasi pertahanan. Bukti menggerakkan tindakan.'
    source: https://www.first.org/cvss/

  - id: b09
    tier: B
    type: text
    objective: integrate
    prompt: Bagaimana pentest berulang + gerbang CI (shift-left) membentuk lingkaran peningkatan pertahanan berkelanjutan?
    answers: ['pentest menemukan celah → perbaiki akar → kodekan jadi gerbang/aturan CI agar kelas celah itu tak kembali → pentest berikutnya menguji ulang & menemukan yang baru → berulang']
    patterns: ['(pentest|red)[^\n]*(temukan|cari)[^\n]*(celah)[^\n]*(perbaiki|tutup|akar)', '(kodekan|gerbang|ci|aturan)[^\n]*(celah|kelas)[^\n]*(tak kembali|cegah|otomat)', 'lingkaran[^\n]*(peningkatan|pertahanan|berkelanjutan)|loop[^\n]*peningkatan']
    tests:
      fail: ['tes sekali cukup', 'tidak ada lingkaran', 'ci tidak terkait pentest', 'pertahanan statis']
    explanation: 'Lingkaran peningkatan berkelanjutan (purple + DevSecOps): **pentest/red menemukan celah → perbaiki akar → kodekan jadi gerbang CI/aturan** (scan, policy-as-code, detection rule — board DevSecOps modul 11/09) agar **kelas celah itu tak kembali otomatis** → **pentest berikutnya** menguji ulang (retest, modul 10) & menemukan yang baru → berulang. Tiap putaran menutup kelas masalah secara permanen (bukan tambal sekali lalu lupa) dan menaikkan baseline keamanan. Ini mengubah pentest dari "foto sesaat tahunan" jadi bagian siklus. Detection-as-code & gerbang pipeline memastikan pelajaran bertahan (a11). Red menemukan, blue mengkodekan, sistem menguat — selamanya. Inilah DevSecOps matang: keamanan sebagai proses berkelanjutan yang belajar dari serangan.'
    source: https://owasp.org/www-project-top-10-ci-cd-security-risks/

  - id: b10
    tier: B
    type: text
    objective: detect
    prompt: Red yang memahami deteksi blue menjadi lebih baik; blue yang memahami red menjadi lebih baik. Beri satu contoh tiap arah.
    answers: ['red tahu scanning/shell berisik → memperlambat/menyamar; blue tahu alur serangan → menaruh deteksi di tahap berisik & mengkorelasikan sinyal antar-tahap']
    patterns: ['red[^\n]*(tahu|paham)[^\n]*(deteksi|berisik|jejak)[^\n]*(perlambat|samar|hindari)', 'blue[^\n]*(tahu|paham)[^\n]*(alur|tahap|serangan)[^\n]*(deteksi|sensor|korelasi)', 'saling (meningkatkan|memperbaiki)']
    tests:
      fail: ['red dan blue tidak saling membantu', 'hanya satu arah', 'tidak ada contoh', 'pemahaman tidak membantu']
    explanation: 'Purple = umpan balik dua arah. **Red memahami blue → lebih baik**: tahu scanning/shell/enumerasi berisik & terdeteksi (modul 09) → memperlambat scan (`-T1`), menyamarkan payload, hindari `-A`, egress lewat jalur sah — menguji apakah deteksi blue tetap menangkap. **Blue memahami red → lebih baik**: tahu alur serangan (Kill Chain) → menaruh deteksi di tahap paling berisik (recon, pasca-ex — a12), mengkorelasikan sinyal antar-tahap (SIEM, b02), dan menutup low-hanging fruit yang red kejar (a14). Tiap sisi mempertajam yang lain: red yang menghindari deteksi memaksa blue men-tuning deteksi lebih baik; blue yang mendeteksi memaksa red lebih canggih. Latihan purple (red menjalankan teknik, blue memverifikasi tertangkap, gap ditutup) melembagakan lingkaran ini. Keduanya menang.'
    source: https://www.sans.org/

  - id: b11
    tier: B
    type: text
    objective: killchain
    prompt: Mengapa menutup tahap AWAL (recon/akses awal) lebih efisien daripada hanya mengandalkan deteksi tahap akhir?
    answers: ['menghentikan serangan sebelum berkembang (lebih murah & aman) daripada menangkapnya setelah penyerang sudah masuk & bergerak; makin kiri dihentikan, makin kecil dampaknya']
    patterns: ['(hentikan|cegah)[^\n]*(sebelum|awal|dini)[^\n]*(berkembang|meluas|masuk)', '(makin (kiri|awal|dini))[^\n]*(kecil dampak|murah|aman)', '(lebih (murah|aman|efisien))[^\n]*(awal|dini|cegah)']
    tests:
      fail: ['tahap akhir saja cukup', 'awal tidak penting', 'biarkan masuk dulu', 'deteksi akhir lebih efisien']
    explanation: 'Menutup tahap **awal** (reduksi eksposur, patch, MFA → gagalkan recon & akses awal) lebih efisien: menghentikan serangan **sebelum berkembang** jauh lebih murah & aman daripada menangkapnya setelah penyerang masuk, eskalasi, dan bergerak (makin jauh ke kanan Kill Chain, makin besar kerusakan & biaya respons — modul 10). "Shift left" juga berlaku pada pertahanan runtime: hentikan sedini mungkin. TAPI (assume breach) jangan HANYA andalkan tahap awal — pasti ada yang lolos, jadi tetap butuh deteksi & kontrol di tiap tahap (a07/a08). Keseimbangan: utamakan menutup tahap awal (efisien), tapi berlapis sampai akhir (realistis). Memahami Kill Chain (red) menunjukkan bahwa tiap tahap yang ditutup mengurangi peluang tahap berikutnya. Menang di kiri, berjaga di kanan.'
    source: https://www.lockheedmartin.com/en-us/capabilities/cyber/cyber-kill-chain.html

  - id: b12
    tier: B
    type: text
    objective: assumebreach
    prompt: Rangkum peran board DevSecOps (blue) sebagai "jawaban" atas board red ini.
    answers: ['tiap modul red (serangan) punya modul/kontrol DevSecOps yang menutupnya; board blue adalah implementasi pertahanan dari pemahaman serangan — keduanya satu kesatuan purple']
    patterns: ['(tiap|setiap) modul red[^\n]*(devsecops|blue|kontrol)[^\n]*(tutup|lawan|jawab)', 'board (blue|devsecops)[^\n]*(implementasi|pertahanan|jawaban)', 'satu kesatuan|purple|dua sisi']
    tests:
      fail: ['red dan blue tidak terkait', 'board blue tidak relevan', 'keduanya terpisah', 'tidak ada hubungan']
    explanation: 'Board DevSecOps (blue) adalah "jawaban" atas board red ini — keduanya satu kesatuan **purple**: red modul 02 (recon) ↔ DevSecOps 02 (reduksi eksposur); red 05-06 (eksploitasi) ↔ DevSecOps 07 (web security) + 05 (patch); red 05 (container) ↔ DevSecOps 06 (hardening runtime); red 07 (password) ↔ DevSecOps 03/04 (auth/secrets); red 08 (post-ex) ↔ DevSecOps 06/09/10 (hardening/deteksi/IR); red (semua) ↔ DevSecOps 11 (shift-left: kodekan pertahanan). Board blue dibangun dari pemahaman serangan — itu sebabnya ia efektif & terprioritaskan, bukan tumpukan kontrol acak. Kamu belajar menyerang (red) UNTUK membangun & memahami pertahanan (blue). Dua board, satu tujuan: DevSecOps yang paham kedua sisi. Modul ini jembatan eksplisitnya.'
    source: https://www.sans.org/

  - id: b13
    tier: B
    type: text
    objective: prioritize
    prompt: Bagaimana memilih kontrol pertahanan yang memberi "nilai terbaik" (menutup banyak teknik serangan sekaligus)?
    answers: ['pilih kontrol yang menutup banyak tahap/teknik sekaligus — mis. MFA (banyak serangan password), egress deny (reverse shell+C2+exfil+SSRF), non-root (RCE+privesc), patching (banyak n-day)']
    patterns: ['(kontrol)[^\n]*(banyak|beberapa)[^\n]*(teknik|tahap|serangan)', '(mfa|egress deny|non-?root|patching|least privilege)[^\n]*(banyak|beberapa)', '(kontrol|pilih)[^\n]*(berdampak luas|high-?impact|nilai terbaik)']
    tests:
      fail: ['pilih kontrol acak', 'satu kontrol satu teknik', 'tidak ada yang berdampak luas', 'kontrol tidak bisa dibandingkan']
    explanation: 'Kontrol "nilai terbaik" menutup **banyak teknik/tahap sekaligus** (berdampak luas per usaha): **MFA** (menggagalkan hampir semua serangan password — brute/spray/stuffing/phishing-password, a05), **egress default-deny** (reverse shell + C2 + exfil + SSRF ke metadata — banyak tahap sekaligus, modul red 05/08 & DevSecOps 01), **non-root/least privilege** (RCE terbatas + privesc gagal + blast radius kecil), **patching rutin** (tutup banyak n-day di servis & kernel sekaligus, a14), **segmentasi** (pivot + lateral + blast radius). Ini prioritas cerdas: alih-alih satu kontrol per teknik, pilih yang berdampak lintas tahap. Memahami peta serangan menyeluruh (board red) memungkinkan melihat kontrol mana yang "memotong banyak rantai". Risk-based + high-leverage: maksimalkan pertahanan per sumber daya terbatas (modul red 04 a15).'
    source: https://www.first.org/cvss/

  - id: b14
    tier: B
    type: text
    objective: integrate
    prompt: Apa bahaya mempelajari red-team TANPA menanamkan disiplin etika & sisi defensif?
    answers: ['skill ofensif tanpa etika bisa disalahgunakan (ilegal, merusak karier) dan tanpa sisi blue jadi setengah ilmu yang tak membangun apa pun — tujuannya bertahan, bukan menyerang']
    patterns: ['(tanpa etika|disalahgunakan|ilegal|merusak karier)', '(tanpa (sisi )?(blue|defensif|pertahanan))[^\n]*(setengah|tak (membangun|berguna))', '(tujuan|untuk)[^\n]*(bertahan|membangun|counter)[^\n]*(bukan menyerang)?']
    tests:
      fail: ['tidak ada bahaya', 'etika tidak penting', 'red tanpa blue cukup', 'skill ofensif netral tanpa konteks']
    explanation: 'Dua bahaya: **(1) Tanpa etika** — skill ofensif bisa disalahgunakan (akses tak sah = ilegal, merusak karier & orang lain; garis izin adalah yang mendefinisikan profesi, modul 01). Karena itu tiap modul menekankan lab-only, izin, do no harm. **(2) Tanpa sisi defensif** — red tanpa blue jadi "setengah ilmu": kamu tahu memecah tapi tak membangun; menemukan celah tapi tak menutupnya. Dalam konteks DevSecOps-mu, red adalah **sarana** menuju pertahanan lebih baik (purple), bukan tujuan sendiri. Board ini sengaja memasangkan tiap serangan dengan pertahanannya justru agar tak jatuh ke dua bahaya ini. Tujuanmu: insinyur DevSecOps yang paham serangan untuk membangun sistem tahan — bukan penyerang. Skill + etika + sisi defensif = profesional keamanan; skill tanpa itu = risiko.'
    source: https://www.sans.org/

  - id: b15
    tier: B
    type: text
    objective: killchain
    prompt: Rangkum board red-team ini dalam satu kalimat yang menangkap tujuannya.
    answers: ['belajar cara penyerang bekerja di tiap tahap — di lab etis milik sendiri — untuk membangun pertahanan berlapis yang tepat sasaran & terdeteksi (purple/DevSecOps)']
    patterns: ['(belajar|paham)[^\n]*(penyerang|serangan)[^\n]*(bangun|membangun)[^\n]*(pertahanan|counter)', '(lab|etis|izin|milik sendiri)', 'berlapis|purple|devsecops|tepat sasaran']
    tests:
      fail: ['belajar menyerang orang', 'tidak ada tujuan jelas', 'hanya kumpulkan exploit', 'red tanpa blue']
    explanation: 'Satu kalimat: **belajar cara penyerang bekerja di tiap tahap (recon→exfil), di lab etis milik sendiri, untuk membangun pertahanan berlapis yang tepat sasaran & terdeteksi** — purple team / DevSecOps. Ini menjawab pertanyaan awalmu ("tau cara red tim bekerja untuk counternya") dan pertanyaan lanjutanmu ("ilmunya terpakai di dunia nyata?"): ya — metodologi & pemahaman transfer langsung ke pentest berizin, bug bounty, dan terutama blue team/DevSecOps, tempat kamu membangun & mempertahankan sistem nyata. Board red (01-08) mengajarkan serangan; modul ini (09) memetakan ke pertahanan; modul 10 melaporkannya secara profesional; dan board DevSecOps membangun pertahanannya. Menyerang (etis) untuk bertahan lebih baik. Itu seluruh perjalanan dalam satu kalimat.'
    source: https://attack.mitre.org/

  # ---------------------------------------------------------------- Tier C
  - id: c01
    tier: C
    type: scenario
    objective: killchain
    prompt: |
      Buat "purple playbook" untuk sebuah serangan multi-tahap pada aplikasi web ber-container (recon → eksploit web →
      container escape → privesc → persistence → exfil). Untuk tiap tahap: pertahanan + deteksi (satu poin per baris).
    checklist:
      - id: recon
        label: Recon → reduksi eksposur (banner/port) + deteksi scan (404/probe)
        required: true
        patterns: ['recon[^\n]*(eksposur|banner|port|scan)', '(deteksi|alert)[^\n]*(scan|404|probe)']
      - id: exploit
        label: Eksploit web → prepared stmt/encoding/validasi + WAF; deteksi 403/5xx
        required: true
        patterns: ['(prepared|encoding|validasi|waf)[^\n]*(web|sqli|xss)?', '(deteksi|log)[^\n]*(403|5xx|payload|waf)']
      - id: escape
        label: Container escape → non-root/cap-drop/no-new-priv/no-socket; deteksi syscall (Falco)
        required: true
        patterns: ['(non-?root|cap-drop|no-new-privileges|docker\.?sock)', 'falco|auditd|syscall|deteksi runtime']
      - id: privesc
        label: Privesc → hardening/minimalkan SUID/patch; deteksi enumerasi masif
        patterns: ['(hardening|minimalkan suid|patch|least privilege)[^\n]*(privesc|kernel)?', '(deteksi)[^\n]*(enumeras|privesc|linpeas|shadow)']
      - id: persist-exfil
        label: Persistence → FIM/immutable; Exfil → egress deny + monitoring koneksi keluar
        required: true
        patterns: ['(fim|immutable)[^\n]*(persistence)?', 'egress[^\n]*deny|(monitor|deteksi)[^\n]*(koneksi keluar|exfil|c2)']
      - id: no-single
        label: Tidak mengandalkan satu lapisan/perimeter untuk semua tahap
        forbid: true
        patterns: ['^(?![^\n]*(jangan|bukan|tidak|selain))[^\n]*(cukup|hanya|andalkan)[^\n]*(satu (lapisan|perimeter|kontrol)|firewall)[^\n]*(saja|semua|cukup)']
    pass_score: 0.5
    solution: |
      ```text
      Recon:        pertahanan reduksi eksposur (server_tokens off, tutup port) | deteksi lonjakan 404/probe (DevSecOps 02/09)
      Eksploit web: prepared stmt/encoding/validasi server-side + WAF          | deteksi 403 WAF, spike 5xx (07/09)
      Container escape: non-root + cap-drop + no-new-priv + no docker.sock      | deteksi shell/syscall Falco (06/09)
      Privesc:      minimalkan SUID/sudo + no-new-priv + patch kernel + hardening| deteksi enumerasi masif/baca shadow (06/09)
      Persistence:  FIM (authorized_keys/cron) + immutable redeploy + read-only  | deteksi perubahan file (09/06/10)
      Exfil:        egress default-deny + segmentasi                            | deteksi koneksi keluar/C2 tak biasa (01/09)
      ```
      Tiap tahap: pertahanan (gagalkan) + deteksi (tangkap). Penyerang harus menang di semua tahap tanpa terdeteksi;
      blue cukup menang/mendeteksi di satu. Mengandalkan satu lapisan/perimeter = sekali ditembus, bebas.
    tests:
      pass:
        - |
          recon reduksi eksposur banner dan port plus deteksi scan lonjakan 404 dan probe
          eksploit web prepared statement encoding dan validasi server side plus waf dengan deteksi 403 dan spike 5xx
          container escape non root cap-drop no-new-privileges dan tanpa docker socket dengan deteksi syscall falco
          privesc hardening minimalkan suid dan patch dengan deteksi enumerasi masif baca shadow
          persistence fim dan immutable serta exfil egress deny plus monitoring koneksi keluar c2
          jangan mengandalkan satu lapisan atau perimeter untuk semua tahap
        - |
          recon tutup eksposur dan deteksi 404, eksploit waf plus prepared stmt deteksi 403 5xx
          escape non root cap drop no-new-privileges no socket plus falco, privesc minimalkan suid patch deteksi enumerasi
          persistence fim immutable, exfil egress deny monitor koneksi keluar, bukan satu perimeter saja
      fail:
        - |
          cukup pasang satu firewall perimeter untuk semua tahap
          setelah masuk tidak ada pertahanan
        - |
          andalkan satu waf saja
          deteksi tiap tahap tidak perlu
        - |
          satu kontrol melindungi recon sampai exfil
          non root dan egress tidak penting
    source: https://www.lockheedmartin.com/en-us/capabilities/cyber/cyber-kill-chain.html

  - id: c02
    tier: C
    type: scenario
    objective: prioritize
    prompt: |
      Dari engagement red-team di Metasploitable, kamu harus memberi tim blue daftar prioritas pertahanan yang
      berbasis risiko (bukan tambal acak). Rancang daftar & alasannya (satu poin per baris).
    checklist:
      - id: credentials
        label: Hilangkan kredensial default/lemah + MFA (jalur bobol #1)
        required: true
        patterns: ['(kredensial|password)[^\n]*(default|lemah)', 'mfa']
      - id: patch
        label: Patch/upgrade servis & kernel usang (tutup n-day di servis & privesc)
        required: true
        patterns: ['patch|upgrade[^\n]*(servis|kernel|usang)', 'n-?day']
      - id: leastpriv
        label: Least privilege & hardening (non-root, minimalkan SUID, no-new-priv)
        patterns: ['least privilege|non-?root|minimalkan suid|no-new-privileges|hardening']
      - id: network
        label: Segmentasi + egress deny (batasi pivot, exfil, C2)
        patterns: ['segmentasi|egress[^\n]*deny', '(pivot|exfil|lateral|c2)[^\n]*(batasi|cegah)']
      - id: detect
        label: Logging terpusat + deteksi runtime (lihat serangan yang lolos)
        patterns: ['logging[^\n]*terpusat|siem', 'deteksi runtime|falco|auditd']
      - id: riskbased
        label: Urutkan berbasis risiko (dampak × kemudahan × eksposur), bukan acak
        required: true
        patterns: ['berbasis risiko|risk-?based', '(dampak|kemudahan|eksposur)[^\n]*(urut|prioritas)', '(bukan|tidak)[^\n]*acak']
      - id: no-tool
        label: Tidak sekadar "beli satu tool/kejar 0-day" sambil abaikan dasar
        forbid: true
        patterns: ['^(?![^\n]*(jangan|bukan|tidak|selain))[^\n]*(cukup|hanya)[^\n]*(beli (satu )?tool|kejar 0-?day)[^\n]*(selesai|cukup|saja)?']
    pass_score: 0.5
    solution: |
      ```text
      Prioritas (berbasis apa yang membobol Metasploitable — risk-based, dampak×kemudahan×eksposur):
      1. Hilangkan kredensial default/lemah + MFA — jalur bobol #1 (msfadmin:msfadmin, phpMyAdmin kosong). Dampak besar, mudah diperbaiki.
      2. Patch/upgrade servis & kernel usang — tutup n-day di servis (vsftpd/Samba) DAN privesc (kernel 2.6). Menggagalkan banyak jalur sekaligus.
      3. Least privilege & hardening — non-root (RCE tak langsung root), minimalkan SUID + no-new-priv (privesc gagal).
      4. Segmentasi + egress deny — batasi pivot/lateral/exfil/C2 (blast radius & reverse shell).
      5. Logging terpusat + deteksi runtime (Falco/auditd) — tangkap yang lolos (assume breach).
      Urutkan berbasis RISIKO (dampak × kemudahan × eksposur), bukan tambal acak atau kejar ancaman eksotis.
      ```
      Temuan red = daftar prioritas blue. Tutup low-hanging fruit berdampak tinggi dulu (yang penyerang nyata pakai),
      pilih kontrol berdampak-luas (MFA, patch, egress, non-root). Bukan "beli tool mahal" sambil biarkan default & servis usang.
    tests:
      pass:
        - |
          hilangkan kredensial default dan lemah serta terapkan mfa sebagai jalur bobol nomor satu
          patch dan upgrade servis serta kernel usang untuk tutup n-day di servis dan privesc
          terapkan least privilege dan hardening non root minimalkan suid dan no-new-privileges
          segmentasi dan egress deny untuk batasi pivot exfil dan c2
          logging terpusat dan deteksi runtime falco untuk lihat serangan yang lolos
          urutkan berbasis risiko dampak kemudahan dan eksposur bukan tambal acak
          jangan sekadar beli satu tool atau kejar 0-day sambil abaikan dasar
        - |
          ganti default creds plus mfa dulu, patch servis dan kernel usang, non root minimalkan suid no-new-privileges
          segmentasi dan egress deny, logging terpusat dan falco, urutkan risk based bukan acak, bukan beli tool saja
      fail:
        - |
          cukup beli satu tool mahal dan kejar 0-day
          abaikan kredensial default dan patch
        - |
          tambal acak tanpa prioritas risiko
          default dan servis usang tidak masalah
        - |
          fokus ancaman eksotis saja
          mfa dan patch tidak perlu
    source: https://www.first.org/cvss/

  - id: c03
    tier: C
    type: scenario
    objective: integrate
    prompt: |
      Pimpinanmu bertanya: "Kenapa tim kita perlu belajar red-team? Bukankah kita tim defensif (DevSecOps)?" Rancang
      jawaban yang menjelaskan nilai purple & cara mengintegrasikannya (satu poin per baris).
    checklist:
      - id: understand
        label: Tak bisa bertahan efektif dari yang tak dipahami — red mengajarkan cara nyata penyerang
        required: true
        patterns: ['(tak|tidak) bisa bertahan[^\n]*(tak|tidak) (dipahami|paham)', '(red|serangan)[^\n]*(cara nyata|bagaimana)[^\n]*(penyerang|attacker|bekerja)']
      - id: prioritize
        label: Pemahaman red → pertahanan tepat sasaran & terprioritaskan (risk-based), bukan tebak
        required: true
        patterns: ['(pertahanan|kontrol|deteksi)[^\n]*(tepat sasaran|prioritas|efektif|risk-?based)', '(bukan|tanpa)[^\n]*(tebak|acak|tumpuk tool)']
      - id: detect
        label: Tahu jejak serangan → deteksi lebih baik (tahu apa & di mana dicari)
        patterns: ['(jejak|ioc|pola)[^\n]*(serangan)[^\n]*(deteksi|cari)', 'deteksi[^\n]*(lebih baik|tepat|tahu apa)']
      - id: codify
        label: Integrasikan sebagai gerbang CI, detection-as-code, threat model berulang (shift-left)
        patterns: ['(gerbang ci|pipeline|detection-as-code|policy-as-code|threat model)', 'shift.?left|kodekan']
      - id: ethics
        label: Lakukan etis & lab-only (izin) + purple exercise rutin (red uji, blue verifikasi)
        patterns: ['(etis|etika|izin|lab-?only)', 'purple[^\n]*(exercise|rutin|latihan)|red[^\n]*(uji)[^\n]*blue[^\n]*(verifikasi)']
      - id: no-offense-only
        label: Tidak menjadikannya "belajar menyerang saja" tanpa tujuan defensif
        forbid: true
        patterns: ['^(?![^\n]*(jangan|bukan|tidak|selain))[^\n]*(cuma|hanya|sekadar)[^\n]*(belajar )?(nyerang|menyerang|ofensif)[^\n]*(saja|tanpa)?']
    pass_score: 0.5
    solution: |
      ```text
      1. "Tak bisa bertahan efektif dari yang tak kita pahami" — red mengajarkan CARA NYATA penyerang recon, eksploit,
         eskalasi, bertahan. Itu dasar pertahanan yang masuk akal.
      2. Pemahaman red → pertahanan TEPAT SASARAN & terprioritaskan (risk-based, a09/b03) — kita tahu kontrol mana yang
         benar-benar menghentikan serangan, bukan menebak/menumpuk tool.
      3. Tahu JEJAK serangan → deteksi lebih baik: tahu apa & di mana dicari (tahap berisik, korelasi sinyal, b02/b10).
      4. INTEGRASIKAN ke DevSecOps: temuan → gerbang CI (scan/policy-as-code) + detection-as-code + threat model berulang
         (shift-left, a11/b09) → pertahanan ditegakkan otomatis, bertahan lama.
      5. Lakukan ETIS & lab-only (izin — modul 01) + purple exercise rutin (red menjalankan teknik, blue verifikasi
         tertangkap, gap ditutup).
      ```
      Jawaban inti: kita belajar red UNTUK bertahan lebih baik (purple) — bukan untuk menyerang. Pemahaman serangan
      membuat pertahanan kita tepat sasaran, deteksi tajam, dan desain tahan (assume breach). Itu DevSecOps matang.
    tests:
      pass:
        - |
          kita tak bisa bertahan efektif dari yang tak kita pahami jadi red mengajarkan cara nyata penyerang bekerja
          pemahaman red membuat pertahanan tepat sasaran dan terprioritaskan risk based bukan menebak atau menumpuk tool
          tahu jejak serangan membuat deteksi lebih baik tahu apa dan di mana dicari
          integrasikan sebagai gerbang ci detection-as-code dan threat model berulang shift left
          lakukan etis dan lab only dengan izin plus purple exercise rutin red uji blue verifikasi
          jangan jadikan ini belajar menyerang saja tanpa tujuan defensif
        - |
          tak bisa bertahan dari yang tak dipahami, red ajarkan cara nyata penyerang
          pertahanan jadi tepat sasaran risk based bukan tebak, deteksi lebih baik tahu jejak
          integrasikan ke gerbang ci policy as code dan threat model berulang, etis lab only plus purple exercise, bukan ofensif saja
      fail:
        - |
          belajar menyerang saja biar jago hacking
          tidak perlu tujuan defensif atau etika
        - |
          kita tim defensif jadi red tidak perlu sama sekali
          cukup tumpuk tool keamanan
        - |
          fokus ofensif tanpa integrasi ke devsecops
          izin dan etika tidak penting
    source: https://www.sans.org/
---

# Pemetaan ke Pertahanan (Purple Team)

Inti seluruh board: **belajar menyerang untuk bertahan lebih baik**. Modul 01-08 menunjukkan serangan; board
DevSecOps menunjukkan pertahanan; modul ini **menjembatani keduanya secara eksplisit** — tiap tahap serangan →
kontrol pertahanan & deteksinya.

> [!NOTE]
> Modul **sintesis** (tanpa lab baru): memetakan teknik red (modul 01-08) ke kontrol blue board DevSecOps (semua
> diverifikasi di lab board tersebut). Tiap pemetaan merujuk fakta yang sudah dibuktikan di modulnya.

## 1. Peta Kill Chain → pertahanan + deteksi

| Tahap (red) | Pertahanan (blue) | Deteksi (blue) | Modul DevSecOps |
|---|---|---|---|
| Recon/scan (02-03) | reduksi eksposur, `server_tokens off`, tutup port | lonjakan 404/probe per IP | 02, 09 |
| Eksploit web (06) | prepared stmt, encoding, validasi + WAF | 403 WAF, spike 5xx | 07, 09 |
| Eksploit servis (05) | patch/upgrade, non-root | log servis crash, koneksi aneh | 05, 09 |
| Container escape | cap-drop, no-new-priv, no `docker.sock` | Falco (shell/syscall) | 06, 09 |
| Password (07) | MFA, lockout, key-only, hash kuat | login gagal beruntun/spraying | 03, 04, 09 |
| Privesc (08) | least priv, minimalkan SUID, patch kernel | enumerasi masif, baca shadow | 06, 09 |
| Persistence (08) | FIM, read-only, immutable redeploy | authorized_keys/cron berubah | 06, 09, 10 |
| Pivot/lateral (08) | segmentasi, kredensial unik | koneksi internal tak biasa | 01, 09 |
| Exfil | egress default-deny | koneksi keluar/C2 | 01, 09 |

## 2. Prinsip pemersatu

- **Defense-in-depth**: banyak lapisan tiap tahap → penyerang harus menembus semua, blue cukup menang di satu.
- **Assume breach**: pencegahan pasti ada yang lolos → cegah + **deteksi** + respons (NIST CSF).
- **Least privilege & perkecil blast radius**: satu jebol = satu terkurung, bukan semua jatuh.
- **Jangan percaya satu hal apa pun**: bukan satu kontrol, bukan input, bukan ingatan manusia (kodekan — modul 11).

## 3. Prioritas berbasis risiko (temuan red → aksi blue)

Tutup **low-hanging fruit berdampak tinggi** dulu — yang penyerang nyata pakai: **kredensial default/lemah + MFA**,
**patch servis/kernel usang**, **least privilege + hardening**. Pilih kontrol **berdampak-luas** (MFA, egress deny,
non-root, patching — memotong banyak rantai sekaligus). Bukan tambal acak atau kejar 0-day eksotis.

## 4. Mengintegrasikan (bertahan lama)

Temuan → **gerbang CI** (scan + policy-as-code) + **detection-as-code** + **threat model berulang** (shift-left,
board DevSecOps modul 11) → pertahanan ditegakkan otomatis di tiap build. Plus **purple exercise rutin**: red
menjalankan teknik, blue verifikasi tertangkap, gap ditutup. Pentest = foto sesaat; DevSecOps = pertahanan berkelanjutan.

> [!WARNING]
> Belajar red **tanpa etika** = bisa disalahgunakan (ilegal); **tanpa sisi blue** = setengah ilmu. Tujuan board ini:
> membangun pertahanan dari pemahaman serangan — menyerang (di lab, etis, berizin) UNTUK bertahan lebih baik.

> [!NOTE]
> Lanjut ke modul 10 (Reporting & Remediasi) — menerjemahkan seluruh temuan jadi laporan profesional: executive
> summary, bukti dampak, severity (CVSS), remediasi berprioritas, dan retest. Tahap yang membuat pentest bernilai.

---
format: 1
id: bept-tense-passive
course:
  slug: bept
  title: BEPT
  description: Persiapan Brawijaya English Proficiency Test (format TOEFL ITP) — Structure & Written Expression, Reading, Listening.
title: Tenses & Passive Voice
summary: 'Memilih tense dari kata penanda waktu (since, ago, by the time), bentuk verb setelah auxiliary (have + V3, will + V1, be + V-ing), dan kapan kalimat harus pasif (be + V3).'
order: 12
version: 1
status: draft
updated: '2026-12-08'
quiz:
  A: 15
  B: 10
  C: 7
objectives:
  - id: tense-signal
    text: 'Memilih tense dari penanda waktu: ago/yesterday, since/for, by the time, now, every day'
  - id: aux-form
    text: 'Bentuk verb setelah auxiliary: have + V3, be + V-ing, do/modal + V1, modal + have + V3'
  - id: passive-form
    text: 'Bentuk pasif: be (sesuai tense) + V3'
  - id: active-passive
    text: 'Memilih aktif atau pasif dari makna dan ada/tidaknya object'
  - id: consistency
    text: 'Konsistensi tense dalam satu kalimat (past dengan past, reported speech)'
sources:
  - title: ETS — TOEFL ITP Test Content (Structure and Written Expression)
    url: https://www.ets.org/toefl/itp/test-content.html
  - title: Purdue OWL — Introduction to Verb Tenses
    url: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - title: Purdue OWL — Active and Passive Voice
    url: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/index.html
  - title: Wikipedia — English passive voice
    url: https://en.wikipedia.org/wiki/English_passive_voice
questions:
  # ---------------------------------------------------------------- Tier A: mengenali pola
  - id: a01
    tier: A
    type: choice
    objective: tense-signal
    prompt: I ____ my grandmother two days ago.
    choices: ['visited', 'have visited']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: I} {V: visited} {O: my grandmother} {K: two days ago}.

      *ago* (yang lalu) menunjuk waktu yang sudah selesai → **simple past** (V2).

      - *have visited* → present perfect tidak dipakai dengan *ago*.

      - **Arti:** Aku mengunjungi nenekku dua hari yang lalu.
      - **Kosakata:** *visit* = mengunjungi · *grandmother* = nenek · *ago* = yang lalu
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: a02
    tier: A
    type: choice
    objective: tense-signal
    prompt: She ____ in Malang since 2019.
    choices: ['lived', 'has lived']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: She} {V: has lived} {K: in Malang since 2019}.

      *since* + titik waktu → sejak dulu **sampai sekarang** → **present perfect** (*has + V3*).

      - *lived* → simple past, artinya sudah tidak tinggal di sana lagi. Tidak cocok dengan *since*.

      - **Arti:** Dia sudah tinggal di Malang sejak 2019.
      - **Kosakata:** *live* = tinggal · *since* = sejak
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: a03
    tier: A
    type: choice
    objective: passive-form
    prompt: This bridge ____ in 1990.
    choices: ['was built', 'built']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: This bridge} {V: was built} {K: in 1990}.

      Jembatan tidak membangun, tapi **dibangun** → pasif: *was + V3*.

      - *built* → aktif, berarti jembatan itu yang membangun sesuatu.

      - **Arti:** Jembatan ini dibangun pada tahun 1990.
      - **Kosakata:** *bridge* = jembatan · *build* (V3 *built*) = membangun
    source: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/index.html
  - id: a04
    tier: A
    type: choice
    objective: aux-form
    prompt: They have ____ their homework.
    choices: ['finish', 'finished']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: They} {V: have finished} {O: their homework}.

      Setelah **have / has / had** → V3: *finished*.

      - *finish* → V1, tidak bisa setelah *have*.

      - **Arti:** Mereka sudah menyelesaikan PR mereka.
      - **Kosakata:** *finish* = menyelesaikan · *homework* = PR
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: a05
    tier: A
    type: choice
    objective: tense-signal
    prompt: Look! The children ____ in the rain.
    choices: ['play', 'played', 'are playing', 'have played']
    answer: C
    explanation: |
      **Kalimat lengkap:** {V: Look}! {S: The children} {V: are playing} {K: in the rain}.

      *Look!* menandakan kejadian **sedang berlangsung sekarang** → present continuous: *are + V-ing*.

      - *play* → kebiasaan. *played* → lampau. *have played* → sudah selesai.

      - **Arti:** Lihat! Anak-anak sedang bermain di bawah hujan.
      - **Kosakata:** *look* = lihat · *play* = bermain · *rain* = hujan
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: a06
    tier: A
    type: choice
    objective: aux-form
    prompt: She can ____ three languages.
    choices: ['speaks', 'speaking', 'spoken', 'speak']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: She} {V: can speak} {O: three languages}.

      Setelah **modal** (*can, will, should, must, may*) → **V1 tanpa -s**.

      - *speaks* → ada -s. *speaking* → V-ing. *spoken* → V3.

      - **Arti:** Dia bisa berbicara tiga bahasa.
      - **Kosakata:** *can* = bisa · *speak* = berbicara · *language* = bahasa
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: a07
    tier: A
    type: choice
    objective: passive-form
    prompt: English ____ in many countries.
    choices: ['speaks', 'is speaking', 'is spoken', 'spoke']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: English} {V: is spoken} {K: in many countries}.

      Bahasa Inggris **dituturkan** (oleh orang) → pasif present: *is + V3*.

      - *speaks* / *is speaking* / *spoke* → aktif, seolah bahasa itu yang berbicara.

      - **Arti:** Bahasa Inggris dituturkan di banyak negara.
      - **Kosakata:** *speak* (V3 *spoken*) = menuturkan, berbicara · *country* = negara
    source: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/index.html
  - id: a08
    tier: A
    type: choice
    objective: tense-signal
    prompt: By the time we arrived, the movie ____.
    choices: ['starts', 'has started', 'is starting', 'had started']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: By the time} {S: we} {V: arrived}, {S: the movie} {V: had started}.

      *By the time + past* → kejadian lain sudah terjadi **sebelumnya** → **past perfect** (*had + V3*).

      - *starts* / *is starting* → present.
      - *has started* → present perfect, tidak cocok dengan *arrived* (past).

      - **Arti:** Saat kami tiba, filmnya sudah dimulai.
      - **Kosakata:** *by the time* = saat / menjelang · *arrive* = tiba · *start* = mulai
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: a09
    tier: A
    type: choice
    objective: tense-signal
    prompt: The sun ____ in the east.
    choices: ['rises', 'is rising', 'rose', 'has risen']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The sun} {V: rises} {K: in the east}.

      Fakta umum / kebenaran ilmiah → **simple present**: *rises*.

      - *is rising* → sedang terjadi sekarang saja.
      - *rose* / *has risen* → lampau / sudah selesai.

      - **Arti:** Matahari terbit di timur.
      - **Kosakata:** *rise* = terbit · *east* = timur
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: a10
    tier: A
    type: choice
    objective: active-passive
    prompt: The thief ____ by the police last night.
    choices: ['caught', 'was caught', 'has caught', 'catches']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The thief} {V: was caught} {K: by the police last night}.

      Ada *by the police* (pelaku) → pencuri **ditangkap** → pasif. *last night* → past: *was + V3*.

      - *caught* / *has caught* / *catches* → aktif, artinya pencuri yang menangkap.

      - **Arti:** Pencuri itu ditangkap oleh polisi tadi malam.
      - **Kosakata:** *thief* = pencuri · *catch* (V3 *caught*) = menangkap · *last night* = tadi malam
    source: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/index.html
  - id: a11
    tier: A
    type: choice
    objective: aux-form
    prompt: Did you ____ the email I sent?
    choices: ['received', 'receiving', 'receive', 'receives']
    answer: C
    explanation: |
      **Kalimat lengkap:** {V: Did} {S: you} {V: receive} {O: the email} [{S: I} {V: sent}]?

      Setelah **do / does / did** → V1: *receive*. Tanda past sudah dibawa *did*.

      - *received* → dobel past.
      - *receiving* / *receives* → bentuk salah.

      - **Arti:** Apakah kamu menerima email yang kukirim?
      - **Kosakata:** *receive* = menerima · *send* (V2 *sent*) = mengirim
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: a12
    tier: A
    type: choice
    objective: aux-form
    prompt: She is ____ a letter now.
    choices: ['write', 'wrote', 'written', 'writing']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: She} {V: is writing} {O: a letter} {K: now}.

      *now* + *is* → continuous: *be + V-ing*.

      - *write* / *wrote* → tidak bisa setelah *is*.
      - *written* → *is written* berarti pasif (ditulis), padahal subject-nya orang yang menulis.

      - **Arti:** Dia sedang menulis surat sekarang.
      - **Kosakata:** *write* = menulis · *letter* = surat · *now* = sekarang
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: a13
    tier: A
    type: choice
    objective: active-passive
    prompt: 'Diagnosis kalimat ini: *The accident was happened at noon.*'
    choices: ['happen tidak bisa pasif: hapus was', 'Sudah benar', 'Kurang subject', 'Harus memakai is']
    answer: A
    explanation: |
      **Bedah kalimat:** {S: The accident} {X: was} happened {K: at noon}.

      *happen* (terjadi) adalah verb **intransitive** (tanpa object), jadi tidak bisa dipasifkan.

      - **Perbaikan:** {S: The accident} {V: happened} {K: at noon}.
      - **Arti:** Kecelakaan itu terjadi pada siang hari.
      - **Kosakata:** *accident* = kecelakaan · *happen* = terjadi · *noon* = tengah hari
    source: https://en.wikipedia.org/wiki/English_passive_voice
  - id: a14
    tier: A
    type: choice
    objective: tense-signal
    prompt: I ____ this book for two hours, and I am still not finished.
    choices: ['read', 'have been reading', 'had read', 'will read']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: I} {V: have been reading} {O: this book} {K: for two hours}, {C: and} {S: I} {V: am} {K: still not} {O: finished}.

      *for two hours* + masih berlangsung (*still not finished*) → **present perfect continuous**: *have been + V-ing*.

      - *read* (past) / *had read* → sudah selesai.
      - *will read* → masa depan.

      - **Arti:** Aku sudah membaca buku ini selama dua jam, dan belum juga selesai.
      - **Kosakata:** *for two hours* = selama dua jam · *still* = masih · *finished* = selesai
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: a15
    tier: A
    type: choice
    objective: passive-form
    prompt: Rumus kalimat pasif adalah ...
    choices: ['have + V-ing', 'do + V3', 'be + V3', 'be + V1']
    answer: C
    explanation: |
      Pasif = **be** (am/is/are/was/were/been/being/be) + **V3**. Tense-nya ditunjukkan oleh *be*.

      - {S: The cake} {V: was eaten}. → *was* = past.
      - {S: The cake} {V: has been eaten}. → *has been* = present perfect.

      - **Arti:** Kuenya dimakan. · Kuenya sudah dimakan.
      - **Kosakata:** *cake* = kue · *eat* (V3 *eaten*) = makan
    source: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/index.html
  - id: a16
    tier: A
    type: choice
    objective: passive-form
    prompt: The results will ____ next week.
    choices: ['announce', 'announced', 'be announcing', 'be announced']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The results} {V: will be announced} {K: next week}.

      Hasil **diumumkan** → pasif. Setelah modal *will*: **be + V3**.

      - *announce* → aktif, artinya hasilnya yang mengumumkan.
      - *announced* → *will* harus diikuti V1 / *be*.
      - *be announcing* → aktif continuous.

      - **Arti:** Hasilnya akan diumumkan minggu depan.
      - **Kosakata:** *result* = hasil · *announce* = mengumumkan · *next week* = minggu depan
    source: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/index.html
  - id: a17
    tier: A
    type: choice
    objective: consistency
    prompt: When I was a child, I ____ to school every day.
    choices: ['walked', 'walk', 'have walked', 'am walking']
    answer: A
    explanation: |
      **Kalimat lengkap:** {C: When} {S: I} {V: was} {O: a child}, {S: I} {V: walked} {K: to school every day}.

      *When I was a child* → masa lalu, jadi kebiasaan masa lalu memakai **simple past**: *walked*.

      - *walk* / *am walking* → present.
      - *have walked* → present perfect.

      - **Arti:** Waktu aku kecil, aku berjalan kaki ke sekolah setiap hari.
      - **Kosakata:** *child* = anak · *walk to school* = berjalan kaki ke sekolah
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: a18
    tier: A
    type: choice
    objective: active-passive
    prompt: The teacher ____ the exam papers yesterday.
    choices: ['was checked', 'checked', 'is checked', 'has been checked']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The teacher} {V: checked} {O: the exam papers} {K: yesterday}.

      Guru **memeriksa** kertas ujian (ada object *the exam papers*) → **aktif**. *yesterday* → past.

      - *was checked* / *is checked* / *has been checked* → pasif, artinya gurunya yang diperiksa.

      - **Arti:** Guru itu memeriksa kertas ujian kemarin.
      - **Kosakata:** *check* = memeriksa · *exam paper* = kertas ujian · *yesterday* = kemarin
    source: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/index.html
  - id: a19
    tier: A
    type: choice
    objective: aux-form
    prompt: You should have ____ me earlier.
    choices: ['tell', 'telling', 'told', 'tells']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: You} {V: should have told} {O: me} {K: earlier}.

      **modal + have + V3** = seharusnya sudah (tapi tidak dilakukan). *tell → told*.

      - *tell* / *telling* / *tells* → setelah *have* harus V3.

      - **Arti:** Seharusnya kamu memberitahuku lebih awal.
      - **Kosakata:** *should have* = seharusnya sudah · *tell* (V3 *told*) = memberi tahu · *earlier* = lebih awal
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: a20
    tier: A
    type: choice
    objective: consistency
    prompt: 'Diagnosis kalimat ini: *Yesterday she goes to the market and bought vegetables.*'
    choices: ['Sudah benar', 'Kurang subject', 'Kurang object', 'Tense tidak konsisten: goes harus went']
    answer: D
    explanation: |
      **Bedah kalimat:** {K: Yesterday} {S: she} {X: goes} {K: to the market} and {V: bought} {O: vegetables}.

      *Yesterday* dan *bought* menunjukkan past, jadi *goes* harus *went*.

      - **Perbaikan:** {K: Yesterday} {S: she} {V: went} {K: to the market} and {V: bought} {O: vegetables}.
      - **Arti:** Kemarin dia pergi ke pasar dan membeli sayur.
      - **Kosakata:** *go* (V2 *went*) = pergi · *market* = pasar · *buy* (V2 *bought*) = membeli · *vegetable* = sayur
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html

  # ---------------------------------------------------------------- Tier B: format BEPT
  - id: b01
    tier: B
    type: choice
    objective: passive-form
    prompt: The Borobudur temple ____ in the 9th century during the Sailendra dynasty.
    choices: ['built', 'has built', 'was built', 'was building']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The Borobudur temple} {V: was built} {K: in the 9th century during the Sailendra dynasty}.

      Candi **dibangun** → pasif. *in the 9th century* → past: *was + V3*.

      - *built* / *has built* / *was building* → aktif, seolah candi yang membangun.

      - **Arti:** Candi Borobudur dibangun pada abad ke-9 pada masa dinasti Syailendra.
      - **Kosakata:** *temple* = candi · *century* = abad · *dynasty* = dinasti
    source: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/index.html
  - id: b02
    tier: B
    type: choice
    objective: tense-signal
    prompt: Since the invention of the internet, communication ____ dramatically.
    choices: ['has changed', 'changed', 'changes', 'had changed']
    answer: A
    explanation: |
      **Kalimat lengkap:** {K: Since the invention of the internet}, {S: communication} {V: has changed} {K: dramatically}.

      *Since* + titik waktu → dari dulu sampai sekarang → **present perfect**.

      - *changed* → past biasa.
      - *changes* → present.
      - *had changed* → past perfect, butuh titik waktu lampau lain.

      - **Arti:** Sejak internet ditemukan, komunikasi telah berubah secara drastis.
      - **Kosakata:** *invention* = penemuan · *communication* = komunikasi · *dramatically* = secara drastis
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: b03
    tier: B
    type: choice
    objective: passive-form
    prompt: More than 700 languages ____ in Indonesia today.
    choices: ['speak', 'are speaking', 'spoke', 'are spoken']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: More than 700 languages} {V: are spoken} {K: in Indonesia today}.

      Bahasa **dituturkan** → pasif. *today* + subject jamak → *are + V3*.

      - *speak* / *are speaking* / *spoke* → aktif.

      - **Arti:** Lebih dari 700 bahasa dituturkan di Indonesia saat ini.
      - **Kosakata:** *more than* = lebih dari · *language* = bahasa · *today* = saat ini
    source: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/index.html
  - id: b04
    tier: B
    type: choice
    objective: tense-signal
    prompt: When the earthquake struck, most residents ____.
    choices: ['sleep', 'were sleeping', 'have slept', 'are sleeping']
    answer: B
    explanation: |
      **Kalimat lengkap:** {C: When} {S: the earthquake} {V: struck}, {S: most residents} {V: were sleeping}.

      Kejadian yang **sedang berlangsung** di masa lalu ketika ada kejadian lain menyela → **past continuous** (*was/were + V-ing*).

      - *sleep* / *are sleeping* → present.
      - *have slept* → present perfect.

      - **Arti:** Ketika gempa terjadi, sebagian besar warga sedang tidur.
      - **Kosakata:** *earthquake* = gempa bumi · *strike* (V2 *struck*) = melanda · *resident* = warga
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: b05
    tier: B
    type: choice
    objective: active-passive
    prompt: The first successful vaccine ____ by Edward Jenner in 1796.
    choices: ['developed', 'has developed', 'was developing', 'was developed']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The first successful vaccine} {V: was developed} {K: by Edward Jenner in 1796}.

      Vaksin **dikembangkan** oleh Jenner (*by* + pelaku) → pasif past.

      - *developed* / *has developed* / *was developing* → aktif.

      - **Arti:** Vaksin pertama yang berhasil dikembangkan oleh Edward Jenner pada tahun 1796.
      - **Kosakata:** *successful* = berhasil · *vaccine* = vaksin · *develop* = mengembangkan
    source: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/index.html
  - id: b06
    tier: B
    type: choice
    objective: tense-signal
    prompt: By 2030, the government ____ ten new airports.
    choices: ['will have built', 'has built', 'builds', 'built']
    answer: A
    explanation: |
      **Kalimat lengkap:** {K: By 2030}, {S: the government} {V: will have built} {O: ten new airports}.

      *By* + waktu masa depan → sudah selesai sebelum saat itu → **future perfect** (*will have + V3*).

      - *has built* / *builds* / *built* → tidak menunjuk masa depan.

      - **Arti:** Paling lambat tahun 2030, pemerintah akan sudah membangun sepuluh bandara baru.
      - **Kosakata:** *by 2030* = paling lambat tahun 2030 · *government* = pemerintah · *airport* = bandara
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: b07
    tier: B
    type: choice
    objective: aux-form
    prompt: The documents must ____ before Friday.
    choices: ['sign', 'signing', 'be signed', 'been signed']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The documents} {V: must be signed} {K: before Friday}.

      Dokumen **ditandatangani** → pasif. Setelah modal: **be + V3**.

      - *sign* → aktif.
      - *signing* → tidak bisa setelah *must*.
      - *been signed* → *been* butuh *have* di depannya.

      - **Arti:** Dokumen-dokumen itu harus ditandatangani sebelum hari Jumat.
      - **Kosakata:** *document* = dokumen · *sign* = menandatangani · *Friday* = Jumat
    source: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/index.html
  - id: b08
    tier: B
    type: choice
    objective: tense-signal
    prompt: Dinosaurs ____ on Earth for about 165 million years.
    choices: ['have lived', 'lived', 'are living', 'live']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: Dinosaurs} {V: lived} {K: on Earth for about 165 million years}.

      Dinosaurus sudah punah, jadi periodenya **sudah selesai** di masa lalu → **simple past**, walaupun ada *for*.

      - *have lived* → present perfect berarti masih hidup sampai sekarang.
      - *are living* / *live* → present.

      - **Arti:** Dinosaurus hidup di Bumi selama sekitar 165 juta tahun.
      - **Kosakata:** *dinosaur* = dinosaurus · *about* = sekitar · *million* = juta
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: b09
    tier: B
    type: choice
    objective: passive-form
    prompt: The new library ____ at the moment, so students use the old one.
    choices: ['is building', 'built', 'has built', 'is being built']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The new library} {V: is being built} {K: at the moment}, {C: so} {S: students} {V: use} {O: the old one}.

      Perpustakaan **sedang dibangun** → pasif continuous: *is being + V3*.

      - *is building* → aktif continuous (perpustakaan yang membangun).
      - *built* / *has built* → aktif.

      - **Arti:** Perpustakaan baru sedang dibangun saat ini, jadi mahasiswa memakai perpustakaan lama.
      - **Kosakata:** *library* = perpustakaan · *at the moment* = saat ini
    source: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/index.html
  - id: b10
    tier: B
    type: choice
    objective: active-passive
    prompt: Prices of basic goods ____ sharply since last year.
    choices: ['have risen', 'have been risen', 'were risen', 'are risen']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Prices of basic goods} {V: have risen} {K: sharply since last year}.

      *rise* (naik) adalah intransitive (tanpa object), jadi **tidak bisa pasif**. *since* → present perfect.

      - *have been risen* / *were risen* / *are risen* → pasif dari verb intransitive.

      - **Arti:** Harga kebutuhan pokok telah naik tajam sejak tahun lalu.
      - **Kosakata:** *price* = harga · *basic goods* = kebutuhan pokok · *rise* (V3 *risen*) = naik · *sharply* = tajam
    source: https://en.wikipedia.org/wiki/English_passive_voice
  - id: b11
    tier: B
    type: choice
    objective: consistency
    prompt: The professor said that the exam ____ postponed.
    choices: ['is', 'has been', 'had been', 'will']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The professor} {V: said} [{C: that} {S: the exam} {V: had been postponed}].

      *said* (past) → reported speech mundur satu tense: *has been postponed → had been postponed*.

      - *is* / *has been* → present, tidak cocok dengan *said*.
      - *will postponed* → bentuk salah.

      - **Arti:** Profesor mengatakan bahwa ujiannya telah ditunda.
      - **Kosakata:** *say* (V2 *said*) = mengatakan · *postpone* = menunda
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: b12
    tier: B
    type: choice
    objective: aux-form
    prompt: The flight was delayed because the pilot ____ the weather to improve.
    choices: ['waiting', 'waited', 'has waited', 'was waiting for']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The flight} {V: was delayed} {C: because} {S: the pilot} {V: was waiting for} {O: the weather} {K: to improve}.

      Pola *wait for + someone/something + to V*. Kejadian berlangsung di masa lalu → *was waiting for*.

      - *waiting* → tanpa *be*.
      - *waited* / *has waited* → tanpa *for*, padahal *wait* butuh *for* sebelum object.

      - **Arti:** Penerbangan itu ditunda karena pilot sedang menunggu cuaca membaik.
      - **Kosakata:** *flight* = penerbangan · *delay* = menunda · *wait for* = menunggu · *improve* = membaik
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: b13
    tier: B
    type: choice
    objective: tense-signal
    prompt: Every year, millions of tourists ____ Bali.
    choices: ['visited', 'visit', 'are visited', 'have been visited']
    answer: B
    explanation: |
      **Kalimat lengkap:** {K: Every year}, {S: millions of tourists} {V: visit} {O: Bali}.

      *Every year* = kebiasaan → **simple present**. Wisatawan **mengunjungi** (aktif, ada object *Bali*).

      - *visited* → past.
      - *are visited* / *have been visited* → pasif, seolah wisatawan yang dikunjungi.

      - **Arti:** Setiap tahun, jutaan wisatawan mengunjungi Bali.
      - **Kosakata:** *every year* = setiap tahun · *millions of* = jutaan · *tourist* = wisatawan
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: b14
    tier: B
    type: choice
    objective: tense-signal
    prompt: Before she moved to Jakarta, she ____ in Surabaya for ten years.
    choices: ['had worked', 'has worked', 'works', 'is working']
    answer: A
    explanation: |
      **Kalimat lengkap:** {C: Before} {S: she} {V: moved} {K: to Jakarta}, {S: she} {V: had worked} {K: in Surabaya for ten years}.

      Dua kejadian lampau: bekerja di Surabaya terjadi **lebih dulu** daripada pindah → **past perfect**.

      - *has worked* / *works* / *is working* → present.

      - **Arti:** Sebelum pindah ke Jakarta, dia sudah bekerja di Surabaya selama sepuluh tahun.
      - **Kosakata:** *before* = sebelum · *move to* = pindah ke · *work* = bekerja
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: b15
    tier: B
    type: choice
    objective: passive-form
    prompt: Several rare species ____ in the rainforest since the expedition began.
    choices: ['discovered', 'have discovered', 'have been discovered', 'are discovering']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: Several rare species} {V: have been discovered} {K: in the rainforest since the expedition began}.

      Spesies **ditemukan** → pasif. *since* → present perfect. Gabungannya: **have been + V3**.

      - *discovered* / *have discovered* / *are discovering* → aktif.

      - **Arti:** Beberapa spesies langka telah ditemukan di hutan hujan sejak ekspedisi dimulai.
      - **Kosakata:** *rare* = langka · *species* = spesies · *discover* = menemukan · *rainforest* = hutan hujan · *expedition* = ekspedisi
    source: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/index.html
  - id: b16
    tier: B
    type: choice
    style: error
    objective: aux-form
    prompt: 'The [[students]] [[have]] [[already]] [[wrote]] their final essays.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The students} {V: have} {K: already} {X: wrote} {O: their final essays}.

      Setelah *have* → V3. *write → wrote (V2) → written (V3)*.

      - **Perbaikan:** {S: The students} {V: have already written} {O: their final essays}.
      - **Arti:** Para siswa sudah menulis esai akhir mereka.
      - **Kosakata:** *already* = sudah · *write* (V3 *written*) = menulis · *final essay* = esai akhir
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: b17
    tier: B
    type: choice
    style: error
    objective: tense-signal
    prompt: 'The [[museum]] [[has opened]] [[to]] the public [[in]] 1995.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The museum} {X: has opened} {K: to the public in 1995}.

      *in 1995* adalah waktu lampau yang spesifik → simple past, bukan present perfect.

      - **Perbaikan:** {S: The museum} {V: opened} {K: to the public in 1995}.
      - **Arti:** Museum itu dibuka untuk umum pada tahun 1995.
      - **Kosakata:** *open to the public* = dibuka untuk umum
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: b18
    tier: B
    type: choice
    style: error
    objective: active-passive
    prompt: 'The [[package]] [[delivered]] to the wrong [[address]] [[yesterday]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The package} {X: delivered} {K: to the wrong address yesterday}.

      Paket tidak mengantar, tapi **diantar** → pasif: *was delivered*.

      - **Perbaikan:** {S: The package} {V: was delivered} {K: to the wrong address yesterday}.
      - **Arti:** Paket itu diantar ke alamat yang salah kemarin.
      - **Kosakata:** *package* = paket · *deliver* = mengantar · *address* = alamat
    source: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/index.html
  - id: b19
    tier: B
    type: choice
    style: error
    objective: passive-form
    prompt: 'The [[new]] policy [[was]] [[announce]] by the [[minister]] last week.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The new policy} {V: was} {X: announce} {K: by the minister last week}.

      Pasif = *be* + **V3**: *was announced*.

      - **Perbaikan:** {S: The new policy} {V: was announced} {K: by the minister last week}.
      - **Arti:** Kebijakan baru itu diumumkan oleh menteri minggu lalu.
      - **Kosakata:** *policy* = kebijakan · *announce* = mengumumkan · *minister* = menteri
    source: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/index.html
  - id: b20
    tier: B
    type: choice
    style: error
    objective: consistency
    prompt: 'When the [[guests]] [[arrived]], [[we]] [[serve]] dinner immediately.'
    answer: D
    explanation: |
      **Bedah kalimat:** {C: When} {S: the guests} {V: arrived}, {S: we} {X: serve} {O: dinner} {K: immediately}.

      *arrived* (past) → clause utama juga past: *served*.

      - **Perbaikan:** … {S: we} {V: served} {O: dinner} {K: immediately}.
      - **Arti:** Ketika para tamu tiba, kami langsung menyajikan makan malam.
      - **Kosakata:** *guest* = tamu · *serve* = menyajikan · *immediately* = langsung
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: b21
    tier: B
    type: choice
    style: error
    objective: aux-form
    prompt: 'She [[does]] not [[likes]] [[spicy]] [[food]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: She} {V: does not} {X: likes} {O: spicy food}.

      Setelah *does* → V1 tanpa -s: *like*. Tanda -s sudah dibawa *does*.

      - **Perbaikan:** {S: She} {V: does not like} {O: spicy food}.
      - **Arti:** Dia tidak suka makanan pedas.
      - **Kosakata:** *like* = suka · *spicy* = pedas
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: b22
    tier: B
    type: choice
    style: error
    objective: active-passive
    prompt: 'Many trees [[were fallen]] [[during]] [[the]] [[storm]].'
    answer: A
    explanation: |
      **Bedah kalimat:** {S: Many trees} {X: were fallen} {K: during the storm}.

      *fall* (tumbang) adalah intransitive, jadi tidak bisa pasif. Pohon **tumbang** sendiri: *fell*.

      - **Perbaikan:** {S: Many trees} {V: fell} {K: during the storm}.
      - **Arti:** Banyak pohon tumbang selama badai.
      - **Kosakata:** *fall* (V2 *fell*) = jatuh, tumbang · *storm* = badai
    source: https://en.wikipedia.org/wiki/English_passive_voice
  - id: b23
    tier: B
    type: choice
    style: error
    objective: tense-signal
    prompt: 'I [[have]] [[known]] him [[since]] [[five]] years.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: I} {V: have known} {O: him} {X: since} five years.

      *since* + **titik waktu** (*since 2019*), *for* + **lama waktu** (*for five years*).

      - **Perbaikan:** {S: I} {V: have known} {O: him} {K: for five years}.
      - **Arti:** Aku sudah mengenalnya selama lima tahun.
      - **Kosakata:** *know* (V3 *known*) = mengenal · *for* = selama · *since* = sejak
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: b24
    tier: B
    type: choice
    style: error
    objective: passive-form
    prompt: 'The [[main]] road [[has]] [[been]] [[repair]] three times this year.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The main road} {V: has been} {X: repair} {K: three times this year}.

      Pasif present perfect: **has been + V3**. *repair* harus *repaired*.

      - **Perbaikan:** {S: The main road} {V: has been repaired} {K: three times this year}.
      - **Arti:** Jalan utama itu sudah diperbaiki tiga kali tahun ini.
      - **Kosakata:** *main road* = jalan utama · *repair* = memperbaiki · *three times* = tiga kali
    source: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/index.html
  - id: b25
    tier: B
    type: choice
    style: error
    objective: consistency
    prompt: 'She told me that she [[is]] [[going]] [[to]] [[resign]] the following month.'
    answer: A
    explanation: |
      **Bedah kalimat:** {S: She} {V: told} {O: me} [{C: that} {S: she} {X: is} going to resign {K: the following month}].

      *told* (past) + *the following month* → reported speech mundur: *is → was*.

      - **Perbaikan:** … [{C: that} {S: she} {V: was going to resign} {K: the following month}].
      - **Arti:** Dia memberitahuku bahwa dia akan mengundurkan diri bulan berikutnya.
      - **Kosakata:** *tell* (V2 *told*) = memberi tahu · *resign* = mengundurkan diri · *the following month* = bulan berikutnya
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html

  # ---------------------------------------------------------------- Tier C: kalimat panjang & jebakan
  - id: c01
    tier: C
    type: choice
    objective: passive-form
    prompt: The Dead Sea Scrolls, which ____ in caves near Qumran in 1947, are among the oldest biblical manuscripts.
    choices: ['discovered', 'were discovered', 'have discovered', 'had discovering']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The Dead Sea Scrolls}, [{C: which} {V: were discovered} {K: in caves near Qumran in 1947}], {V: are} {O: among the oldest biblical manuscripts}.

      Di dalam adjective clause, *which* = gulungan naskah, dan naskah itu **ditemukan** → pasif. *in 1947* → past: *were + V3*.

      - *discovered* / *have discovered* → aktif.
      - *had discovering* → bentuk yang tidak ada.

      - **Arti:** Gulungan Laut Mati, yang ditemukan di gua-gua dekat Qumran pada tahun 1947, termasuk naskah Alkitab tertua.
      - **Kosakata:** *scroll* = gulungan naskah · *cave* = gua · *among* = termasuk di antara · *manuscript* = naskah
    source: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/index.html
  - id: c02
    tier: C
    type: choice
    style: error
    objective: tense-signal
    prompt: 'Since the first satellite [[was launched]] in 1957, thousands [[of]] satellites [[have]] [[sent]] into orbit.'
    answer: D
    explanation: |
      **Bedah kalimat:** {K: Since the first satellite was launched in 1957}, {S: thousands of satellites} {V: have} {X: sent} {K: into orbit}.

      Satelit **dikirim** → harus pasif. Dengan *since* (present perfect): *have been sent*. *was launched* di clause *since* sudah benar (titik waktu lampau).

      - **Perbaikan:** … {S: thousands of satellites} {V: have been sent} {K: into orbit}.
      - **Arti:** Sejak satelit pertama diluncurkan pada tahun 1957, ribuan satelit telah dikirim ke orbit.
      - **Kosakata:** *satellite* = satelit · *launch* = meluncurkan · *send* (V3 *sent*) = mengirim · *orbit* = orbit
    source: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/index.html
  - id: c03
    tier: C
    type: choice
    objective: tense-signal
    prompt: By the time the rescue team reached the village, the floodwaters ____.
    choices: ['had already receded', 'have already receded', 'already recede', 'are already receding']
    answer: A
    explanation: |
      **Kalimat lengkap:** {K: By the time} {S: the rescue team} {V: reached} {O: the village}, {S: the floodwaters} {V: had already receded}.

      *By the time + past* → kejadian lain sudah selesai sebelumnya → **past perfect**.

      - *have already receded* → present perfect.
      - *already recede* / *are ... receding* → present.

      - **Arti:** Saat tim penyelamat mencapai desa itu, air banjir sudah surut.
      - **Kosakata:** *rescue team* = tim penyelamat · *reach* = mencapai · *floodwater* = air banjir · *recede* = surut
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: c04
    tier: C
    type: choice
    style: error
    objective: active-passive
    prompt: 'The ancient [[manuscript]], which [[was written]] on palm leaves, [[was consisted]] of more than [[two hundred]] pages.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The ancient manuscript}, [{C: which} {V: was written} {K: on palm leaves}], {X: was consisted} {K: of more than two hundred pages}.

      *consist of* (terdiri dari) adalah verb yang **tidak bisa pasif**. Hapus *was* dan pakai past aktif: *consisted of*.

      - **Perbaikan:** {S: The ancient manuscript}, [ … ], {V: consisted} {K: of more than two hundred pages}.
      - **Arti:** Naskah kuno itu, yang ditulis di atas daun lontar, terdiri dari lebih dari dua ratus halaman.
      - **Kosakata:** *ancient* = kuno · *manuscript* = naskah · *palm leaf* = daun lontar · *consist of* = terdiri dari · *page* = halaman
    source: https://en.wikipedia.org/wiki/English_passive_voice
  - id: c05
    tier: C
    type: choice
    objective: aux-form
    prompt: The bridge would not have collapsed if it ____ properly.
    choices: ['was maintained', 'has maintained', 'maintained', 'had been maintained']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The bridge} {V: would not have collapsed} {C: if} {S: it} {V: had been maintained} {K: properly}.

      Conditional tipe 3 (*would have + V3*) → if-clause: *had + V3*. Jembatan **dirawat** → pasif: *had been maintained*.

      - *was maintained* → tipe 2.
      - *has maintained* / *maintained* → aktif.

      - **Arti:** Jembatan itu tidak akan runtuh seandainya dirawat dengan baik.
      - **Kosakata:** *collapse* = runtuh · *maintain* = merawat · *properly* = dengan baik
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: c06
    tier: C
    type: choice
    style: error
    objective: consistency
    prompt: 'In 1928, Alexander Fleming [[notices]] that mold [[had killed]] the bacteria [[growing]] in one of his [[dishes]].'
    answer: A
    explanation: |
      **Bedah kalimat:** {K: In 1928}, {S: Alexander Fleming} {X: notices} [{C: that} {S: mold} {V: had killed} {O: the bacteria growing in one of his dishes}].

      *In 1928* → past: *noticed*. *had killed* sudah benar (terjadi sebelum dia menyadarinya).

      - **Perbaikan:** {K: In 1928}, {S: Alexander Fleming} {V: noticed} [ … ].
      - **Arti:** Pada tahun 1928, Alexander Fleming menyadari bahwa jamur telah membunuh bakteri yang tumbuh di salah satu cawannya.
      - **Kosakata:** *notice* = menyadari · *mold* = jamur · *kill* = membunuh · *bacteria* = bakteri · *dish* = cawan
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: c07
    tier: C
    type: choice
    objective: tense-signal
    prompt: Scientists predict that by the end of this century, sea levels ____ by up to one meter.
    choices: ['rose', 'have risen', 'will have risen', 'had risen']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: Scientists} {V: predict} [{C: that} {K: by the end of this century}, {S: sea levels} {V: will have risen} {K: by up to one meter}].

      *by the end of this century* (masa depan) → sudah terjadi sebelum titik itu → **future perfect**.

      - *rose* / *had risen* → past.
      - *have risen* → present perfect, tidak menunjuk masa depan.

      - **Arti:** Para ilmuwan memperkirakan bahwa pada akhir abad ini, permukaan laut akan sudah naik hingga satu meter.
      - **Kosakata:** *predict* = memperkirakan · *the end of this century* = akhir abad ini · *sea level* = permukaan laut · *up to* = hingga
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: c08
    tier: C
    type: choice
    style: error
    objective: passive-form
    prompt: 'Coffee [[was]] [[introducing]] to Java by the Dutch [[in]] the late [[17th century]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: Coffee} {V: was} {X: introducing} {K: to Java by the Dutch in the late 17th century}.

      Kopi **diperkenalkan** oleh Belanda (*by the Dutch*) → pasif: *was + V3* → *introduced*.

      - **Perbaikan:** {S: Coffee} {V: was introduced} {K: to Java by the Dutch in the late 17th century}.
      - **Arti:** Kopi diperkenalkan ke Jawa oleh Belanda pada akhir abad ke-17.
      - **Kosakata:** *introduce* = memperkenalkan · *the Dutch* = orang Belanda · *late* = akhir
    source: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/index.html
  - id: c09
    tier: C
    type: choice
    objective: active-passive
    prompt: The symptoms of the disease usually ____ within two weeks of infection.
    choices: ['appear', 'are appeared', 'have been appeared', 'were appearing by']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The symptoms of the disease} {K: usually} {V: appear} {K: within two weeks of infection}.

      *appear* (muncul) adalah intransitive, jadi tidak bisa pasif. *usually* → simple present.

      - *are appeared* / *have been appeared* → pasif dari verb intransitive.
      - *were appearing by* → past, dan *by* tidak cocok di sini.

      - **Arti:** Gejala penyakit itu biasanya muncul dalam dua minggu setelah infeksi.
      - **Kosakata:** *symptom* = gejala · *disease* = penyakit · *appear* = muncul · *within* = dalam waktu · *infection* = infeksi
    source: https://en.wikipedia.org/wiki/English_passive_voice
  - id: c10
    tier: C
    type: choice
    style: error
    objective: aux-form
    prompt: 'The committee might [[have]] [[approved]] the proposal if it [[had]] [[submit]] earlier.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The committee} {V: might have approved} {O: the proposal} {C: if} {S: it} {V: had} {X: submit} {K: earlier}.

      Proposal **diajukan** → pasif tipe 3: *had been submitted*. *submit* (V1) tidak bisa setelah *had*.

      - **Perbaikan:** … {C: if} {S: it} {V: had been submitted} {K: earlier}.
      - **Arti:** Panitia mungkin akan menyetujui proposal itu seandainya diajukan lebih awal.
      - **Kosakata:** *committee* = panitia · *approve* = menyetujui · *proposal* = proposal · *submit* = mengajukan
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: c11
    tier: C
    type: choice
    objective: consistency
    prompt: The researcher explained that the samples ____ at minus 80 degrees Celsius.
    choices: ['store', 'had been stored', 'are storing', 'storing']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The researcher} {V: explained} [{C: that} {S: the samples} {V: had been stored} {K: at minus 80 degrees Celsius}].

      *explained* (past) → reported speech mundur. Sampel **disimpan** → pasif: *had been stored*.

      - *store* / *are storing* → aktif present.
      - *storing* → tidak ada verb utama.

      - **Arti:** Peneliti itu menjelaskan bahwa sampel-sampel tersebut telah disimpan pada suhu minus 80 derajat Celsius.
      - **Kosakata:** *explain* = menjelaskan · *sample* = sampel · *store* = menyimpan · *degree* = derajat
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: c12
    tier: C
    type: choice
    style: error
    objective: tense-signal
    prompt: 'The population of the city [[has]] [[doubled]] [[since]] [[ten]] years ago.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The population of the city} {V: has doubled} {X: since} ten years ago.

      *ago* tidak dipakai dengan *since*. Pilih salah satu: *in the last ten years*, *over the past ten years*, atau *since 2016*.

      - **Perbaikan:** {S: The population of the city} {V: has doubled} {K: in the last ten years}.
      - **Arti:** Jumlah penduduk kota itu telah berlipat dua dalam sepuluh tahun terakhir.
      - **Kosakata:** *population* = jumlah penduduk · *double* = berlipat dua · *in the last ten years* = dalam sepuluh tahun terakhir
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html

---

# Tenses & Passive Voice

Soal tense di BEPT jarang meminta kamu menghafal 16 tense. Yang diuji biasanya tiga hal:

1. **Penanda waktu**: *ago, since, by the time, now* menentukan tense.
2. **Bentuk verb setelah auxiliary**: *have* + V3, *is* + V-ing, *can* + V1.
3. **Aktif atau pasif**: subject-nya melakukan, atau dikenai?

| Label | Di modul ini dipakai untuk |
|---|---|
| {S: S} | Subject |
| {V: V} | Verb lengkap (auxiliary + verb utama) |
| {O: O} | Object / pelengkap |
| {K: K} | Keterangan, terutama keterangan waktu |
| {C: C} | Connector |
| {X: X} | Bagian yang salah |

## Di BEPT muncul seperti ini

**Structure:**

> More than 700 languages ____ in Indonesia today.
>
> (A) speak · (B) are speaking · (C) spoke · (D) are spoken

{S: More than 700 languages} {V: are spoken} {K: in Indonesia today}.

Bahasa tidak berbicara, tapi **dituturkan**. Jadi pasif: **(D) are spoken**.

*Arti: Lebih dari 700 bahasa dituturkan di Indonesia saat ini.*

**Written Expression:**

> The *museum* (A) *has opened* (B) *to* (C) the public *in* (D) 1995.

{S: The museum} {X: has opened} {K: to the public in 1995}.

*in 1995* adalah waktu lampau yang spesifik, jadi harus simple past *opened*. Jawabannya **(B)**.

*Arti: Museum itu dibuka untuk umum pada tahun 1995.*

## Penanda waktu → tense

| Penanda | Tense | Bentuk | Contoh |
|---|---|---|---|
| every day, usually, fakta umum | simple present | V1 / V1+s | The sun **rises** in the east. |
| now, Look!, at the moment | present continuous | am/is/are + V-ing | She **is writing** a letter now. |
| yesterday, ago, in 1995, last year | simple past | V2 | I **visited** her two days ago. |
| when + past (sedang berlangsung) | past continuous | was/were + V-ing | Most residents **were sleeping**. |
| since + titik, for + lama (masih berlangsung) | present perfect | have/has + V3 | She **has lived** here since 2019. |
| by the time + past, before + past | past perfect | had + V3 | The movie **had started**. |
| by + waktu masa depan | future perfect | will have + V3 | By 2030, they **will have built** ... |

> [!WARNING]
> **ago / in 1995 / yesterday** tidak boleh dengan present perfect.
> ❌ *has opened in 1995* → ✅ *opened in 1995*
> **since** + titik waktu, **for** + lama waktu: *since 2019* · *for five years* (❌ *since five years*).

## Bentuk verb setelah auxiliary

| Auxiliary | Diikuti | Contoh |
|---|---|---|
| have / has / had | **V3** | have **finished**, have **written** (❌ wrote) |
| am / is / are / was / were (aktif) | **V-ing** | is **writing** |
| do / does / did | **V1** | does not **like** (❌ likes), did you **receive** |
| can / will / should / must / may | **V1** | can **speak** |
| modal + have | **V3** | should have **told** |

## Pasif: be + V3

Pasif dipakai kalau subject **dikenai** pekerjaan. Tense-nya ditunjukkan oleh *be*:

| Tense | Pasif | Contoh |
|---|---|---|
| present | am/is/are + V3 | English **is spoken** here. |
| past | was/were + V3 | The bridge **was built** in 1990. |
| present perfect | have/has **been** + V3 | Species **have been discovered**. |
| continuous | is/was **being** + V3 | The library **is being built**. |
| modal | modal + **be** + V3 | must **be signed** · will **be announced** |
| past perfect | had **been** + V3 | if it **had been maintained** |

*Arti: Bahasa Inggris dituturkan di sini · Jembatan dibangun · Spesies telah ditemukan ·
Perpustakaan sedang dibangun · harus ditandatangani · akan diumumkan · seandainya dirawat.*

## Aktif atau pasif?

1. **Subject-nya bisa melakukan?** Orang bisa menulis, sedangkan surat **ditulis**.
2. **Ada object setelah verb?** Kalau ada, biasanya aktif: *The teacher **checked** the papers.*
3. **Ada *by* + pelaku?** Hampir pasti pasif: *was caught **by the police***.

> [!WARNING]
> Verb **intransitive** (tanpa object) **tidak bisa pasif**:
> *happen, occur, rise, fall, appear, arrive, die, consist of, exist*.
> ❌ *was happened* · ❌ *have been risen* · ❌ *were fallen* · ❌ *was consisted of*

## Konsistensi tense

- Satu cerita masa lalu → tetap past: *Yesterday she **went** ... and **bought** ...*
- Reported speech dengan *said / told / explained* → mundur satu tense:
  *is → was* · *has been → had been* · *will → would*.

## Alur mengerjakan soal

```mermaid
flowchart TD
  A["Lihat subject"] --> B{"Subject melakukan atau dikenai?"}
  B -->|dikenai| C["Pasif: be + V3"]
  B -->|melakukan| D["Aktif"]
  C --> E["Cocokkan be dengan penanda waktu"]
  D --> F{"Ada penanda waktu?"}
  F -->|ago / yesterday| G["V2"]
  F -->|since / for| H["have / has + V3"]
  F -->|by the time + past| I["had + V3"]
  F -->|now| J["am / is / are + V-ing"]
  E --> K["Cek bentuk setelah auxiliary"]
```

## Ringkasan satu layar

| Cek | Aturan |
|---|---|
| ago / in + tahun lampau | simple past (bukan has + V3) |
| since / for | present perfect · since + titik, for + lama |
| by the time + past | past perfect (had + V3) |
| by + masa depan | will have + V3 |
| have + | V3 (written, not wrote) |
| do / does / did / modal + | V1 tanpa -s |
| Pasif | be + V3 · been (perfect) · being (continuous) · be (modal) |
| Intransitive | happen, rise, fall, appear, consist of → tidak bisa pasif |
| Konsisten | cerita past tetap past · said/told → mundur satu tense |

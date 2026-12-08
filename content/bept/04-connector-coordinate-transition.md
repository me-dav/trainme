---
format: 1
id: bept-connector
course:
  slug: bept
  title: BEPT
  description: Persiapan Brawijaya English Proficiency Test (format TOEFL ITP) — Structure & Written Expression, Reading, Listening.
title: 'Connector: Coordinate & Transition'
summary: FANBOYS menggabungkan dua clause, sedangkan however/therefore bukan connector. Cara memilih penghubung sesuai makna, memakai pasangan both...and/either...or, dan menghindari connector dobel.
order: 4
version: 1
status: draft
updated: '2026-12-08'
quiz:
  A: 15
  B: 10
  C: 7
objectives:
  - id: fanboys
    text: 'Menggabungkan dua clause dengan coordinating conjunction (for, and, nor, but, or, yet, so) + koma'
  - id: meaning
    text: 'Memilih connector sesuai hubungan makna: tambahan, kontras, akibat, pilihan, alasan'
  - id: transition
    text: 'Tahu bahwa however, therefore, moreover, nevertheless bukan connector, jadi butuh titik atau titik koma'
  - id: double
    text: 'Menghindari connector dobel (although...but, because...so)'
  - id: paired
    text: 'Memakai pasangan yang tepat: both...and, either...or, neither...nor, not only...but also'
sources:
  - title: ETS — TOEFL ITP Test Content (Structure and Written Expression)
    url: https://www.ets.org/toefl/itp/test-content.html
  - title: Purdue OWL — Run-ons, Comma Splices, and Fused Sentences
    url: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/runonsentences.html
  - title: Purdue OWL — Commas vs. Semicolons
    url: https://owl.purdue.edu/owl/general_writing/punctuation/commas/commas_vs_semicolons.html
  - title: Purdue OWL — Sentence Punctuation Patterns
    url: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
questions:
  # ---------------------------------------------------------------- Tier A: mengenali pola
  - id: a01
    tier: A
    type: choice
    objective: meaning
    prompt: I wanted to go to the beach, ____ it started to rain.
    choices: ['but', 'so']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: I} {V: wanted} {O: to go to the beach}, {C: but} {S: it} {V: started} {O: to rain}.

      Ingin ke pantai **lawan** turun hujan: hubungannya **kontras**, jadi pakai *but* (tetapi).

      - *so* → akibat ("jadi"). Hujan bukan akibat dari keinginan ke pantai.

      - **Arti:** Aku ingin pergi ke pantai, tetapi hujan mulai turun.
      - **Kosakata:** *want* = ingin · *beach* = pantai · *start* = mulai · *rain* = hujan
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: a02
    tier: A
    type: choice
    objective: meaning
    prompt: She studied very hard, ____ she passed the exam easily.
    choices: ['but', 'so']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: She} {V: studied} {K: very hard}, {C: so} {S: she} {V: passed} {O: the exam} {K: easily}.

      Belajar keras → **akibatnya** lulus dengan mudah. Pakai *so* (jadi, sehingga).

      - *but* → kontras, padahal kedua clause sejalan.

      - **Arti:** Dia belajar sangat keras, jadi dia lulus ujian dengan mudah.
      - **Kosakata:** *study hard* = belajar keras · *pass* = lulus · *easily* = dengan mudah
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: a03
    tier: A
    type: choice
    objective: meaning
    prompt: You can pay by cash ____ by credit card.
    choices: ['or', 'nor']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: You} {V: can pay} {K: by cash} {C: or} {K: by credit card}.

      Dua **pilihan** → *or* (atau).

      - *nor* → hanya dipakai untuk makna negatif (*tidak ... dan juga tidak*), biasanya berpasangan dengan *neither*.

      - **Arti:** Kamu bisa membayar dengan uang tunai atau kartu kredit.
      - **Kosakata:** *pay* = membayar · *cash* = uang tunai · *credit card* = kartu kredit
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: a04
    tier: A
    type: choice
    objective: fanboys
    prompt: Mana yang **bukan** coordinating conjunction (FANBOYS)?
    choices: ['and', 'yet', 'for', 'however']
    answer: D
    explanation: |
      FANBOYS = **F**or, **A**nd, **N**or, **B**ut, **O**r, **Y**et, **S**o. Hanya tujuh kata ini yang bisa menggabungkan dua clause dengan koma.

      *however* (namun) adalah **transition** (conjunctive adverb). Artinya mirip *but*, tapi ia **tidak bisa** menggabungkan dua clause dengan koma saja.

      - {S: It} {V: rained}, {C: but} {S: we} {V: went out}. ✅
      - {S: It} {V: rained}; however, {S: we} {V: went out}. ✅

      - **Arti:** Hujan turun, tetapi kami tetap pergi keluar.
      - **Kosakata:** *yet* = namun · *for* = karena (formal) · *however* = namun, akan tetapi
    source: https://owl.purdue.edu/owl/general_writing/punctuation/commas/commas_vs_semicolons.html
  - id: a05
    tier: A
    type: choice
    objective: transition
    prompt: 'Diagnosis kalimat ini: *The test was difficult, however, most students passed.*'
    choices: ['Sudah benar', 'Salah: harus pakai because', 'Salah: kurang subject', 'Salah: however bukan connector, perlu titik koma (;) sebelumnya']
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The test} {V: was} {O: difficult}, {X: however}, {S: most students} {V: passed}.

      Ada dua clause. *however* **bukan connector**, jadi dua clause itu hanya disambung koma. Ini disebut *comma splice*.

      - **Perbaikan 1:** {S: The test} {V: was} {O: difficult}; however, {S: most students} {V: passed}.
      - **Perbaikan 2:** {S: The test} {V: was} {O: difficult}, {C: but} {S: most students} {V: passed}.
      - **Arti:** Tesnya sulit; namun, sebagian besar siswa lulus.
      - **Kosakata:** *difficult* = sulit · *however* = namun · *most* = sebagian besar
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/runonsentences.html
  - id: a06
    tier: A
    type: choice
    objective: double
    prompt: 'Diagnosis kalimat ini: *Although the room was small, but it was comfortable.*'
    choices: ['Sudah benar', 'Kurang verb', 'Connector dobel', 'Kurang subject']
    answer: C
    explanation: |
      **Bedah kalimat:** {C: Although} {S: the room} {V: was} {O: small}, {X: but} {S: it} {V: was} {O: comfortable}.

      2 verb hanya butuh **1** connector. *Although* dan *but* sama-sama connector dengan makna kontras, jadi salah satunya harus dibuang.

      - **Perbaikan:** {C: Although} {S: the room} {V: was} {O: small}, {S: it} {V: was} {O: comfortable}.
      - **Arti:** Meskipun kamarnya kecil, kamar itu nyaman.
      - **Kosakata:** *although* = meskipun · *small* = kecil · *comfortable* = nyaman
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: a07
    tier: A
    type: choice
    objective: paired
    prompt: Both my brother ____ my sister live in Malang.
    choices: ['and', 'or']
    answer: A
    explanation: |
      **Kalimat lengkap:** {C: Both} {S: my brother} {C: and} {S: my sister} {V: live} {K: in Malang}.

      Pasangan tetap: **both ... and** (baik ... maupun).

      - **Arti:** Baik kakak laki-lakiku maupun kakak perempuanku tinggal di Malang.
      - **Kosakata:** *both...and* = baik...maupun · *brother* = saudara laki-laki · *sister* = saudara perempuan
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a08
    tier: A
    type: choice
    objective: paired
    prompt: You can choose either the red one ____ the blue one.
    choices: ['nor', 'or']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: You} {V: can choose} {O: {C: either} the red one {C: or} the blue one}.

      Pasangan tetap: **either ... or** (salah satu: ... atau ...).

      - *nor* → pasangan *neither*.

      - **Arti:** Kamu bisa memilih yang merah atau yang biru.
      - **Kosakata:** *choose* = memilih · *either...or* = ... atau ...
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a09
    tier: A
    type: choice
    objective: paired
    prompt: Neither the teacher ____ the students knew the answer.
    choices: ['or', 'nor']
    answer: B
    explanation: |
      **Kalimat lengkap:** {C: Neither} {S: the teacher} {C: nor} {S: the students} {V: knew} {O: the answer}.

      Pasangan tetap: **neither ... nor** (baik ... maupun ... tidak).

      - *or* → pasangan *either*.

      - **Arti:** Baik guru maupun para siswa tidak tahu jawabannya.
      - **Kosakata:** *neither...nor* = baik...maupun...tidak · *know* (V2 *knew*) = tahu · *answer* = jawaban
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a10
    tier: A
    type: choice
    objective: meaning
    prompt: He is very rich, ____ he is not happy.
    choices: ['yet', 'so']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: He} {V: is} {O: very rich}, {C: yet} {S: he} {V: is not} {O: happy}.

      Kaya **lawan** tidak bahagia: kontras. *yet* artinya sama dengan *but* (namun).

      - *so* → akibat. Tidak bahagia bukan akibat dari kaya.

      - **Arti:** Dia sangat kaya, namun dia tidak bahagia.
      - **Kosakata:** *rich* = kaya · *yet* = namun · *happy* = bahagia
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: a11
    tier: A
    type: choice
    objective: transition
    prompt: It was raining heavily. ____, the match was not cancelled.
    choices: ['Because', 'Although', 'However', 'So that']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: It} {V: was raining} {K: heavily}. However, {S: the match} {V: was not cancelled}.

      Kalimat pertama sudah ditutup titik. Kalimat kedua berdiri sendiri, dan hubungannya **kontras** (hujan, tapi tidak dibatalkan). Transition di awal kalimat + koma: *However*.

      - *Because* / *Although* / *So that* → connector yang menjadikan kalimat kedua clause tidak lengkap (perlu clause utama lagi).

      - **Arti:** Hujan turun dengan deras. Namun, pertandingan tidak dibatalkan.
      - **Kosakata:** *heavily* = deras · *match* = pertandingan · *cancel* = membatalkan
    source: https://owl.purdue.edu/owl/general_writing/punctuation/commas/commas_vs_semicolons.html
  - id: a12
    tier: A
    type: choice
    objective: transition
    prompt: The main road was closed. ____, we had to take another route.
    choices: ['Although', 'Because', 'Therefore', 'Despite']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The main road} {V: was closed}. Therefore, {S: we} {V: had to take} {O: another route}.

      Jalan ditutup → **akibatnya** harus lewat jalan lain. Transition akibat: *Therefore* (oleh karena itu).

      - *Although* / *Because* → connector, membuat kalimat kedua jadi clause tidak lengkap.
      - *Despite* → preposition, harus diikuti noun.

      - **Arti:** Jalan utama ditutup. Oleh karena itu, kami harus mengambil rute lain.
      - **Kosakata:** *main road* = jalan utama · *closed* = ditutup · *therefore* = oleh karena itu · *route* = rute, jalur
    source: https://owl.purdue.edu/owl/general_writing/punctuation/commas/commas_vs_semicolons.html
  - id: a13
    tier: A
    type: choice
    objective: fanboys
    prompt: 'Diagnosis kalimat ini: *It was late, we went home.*'
    choices: ['Sudah benar', 'Kurang subject', 'Kurang verb', 'Kurang connector antara dua clause']
    answer: D
    explanation: |
      **Bedah kalimat:** {S: It} {V: was} {O: late}, {S: we} {V: went} {K: home}.

      2 verb (*was*, *went*), 0 connector. **Koma bukan connector.** Ini disebut *comma splice*.

      - **Perbaikan:** {S: It} {V: was} {O: late}, {C: so} {S: we} {V: went} {K: home}.
      - **Arti:** Hari sudah malam, jadi kami pulang.
      - **Kosakata:** *late* = larut, terlambat · *go home* (V2 *went*) = pulang
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/runonsentences.html
  - id: a14
    tier: A
    type: choice
    objective: meaning
    prompt: Hubungan makna yang dibawa oleh *so* adalah ...
    choices: ['kontras (tetapi)', 'pilihan (atau)', 'akibat (jadi)', 'tambahan (dan)']
    answer: C
    explanation: |
      *so* menunjukkan **akibat**: clause kedua adalah hasil dari clause pertama.

      - {S: I} {V: was} {O: hungry}, {C: so} {S: I} {V: ate} {O: a sandwich}.

      Ringkasnya: *and* = tambahan, *but/yet* = kontras, *or* = pilihan, *so* = akibat, *for* = alasan, *nor* = tambahan negatif.

      - **Arti:** Aku lapar, jadi aku makan roti lapis.
      - **Kosakata:** *hungry* = lapar · *eat* (V2 *ate*) = makan · *sandwich* = roti lapis
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: a15
    tier: A
    type: choice
    objective: paired
    prompt: She speaks not only English ____ Japanese.
    choices: ['and also', 'but also']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: She} {V: speaks} {O: {C: not only} English {C: but also} Japanese}.

      Pasangan tetap: **not only ... but also** (tidak hanya ... tetapi juga).

      - *and also* → bukan pasangan *not only*.

      - **Arti:** Dia tidak hanya berbicara bahasa Inggris, tetapi juga bahasa Jepang.
      - **Kosakata:** *speak* = berbicara · *not only...but also* = tidak hanya...tetapi juga
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a16
    tier: A
    type: choice
    objective: transition
    prompt: Kalimat mana yang tanda bacanya **benar**?
    choices: ['I was tired, therefore, I went to bed early.', 'I was tired therefore I went to bed early.', 'I was tired; therefore, I went to bed early.', 'I was tired, therefore I went to bed early.']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: I} {V: was} {O: tired}; therefore, {S: I} {V: went} {K: to bed early}.

      *therefore* adalah transition, bukan connector. Dua clause harus dipisah **titik koma (;)** atau titik, lalu *therefore* diikuti koma.

      - Pilihan dengan koma saja atau tanpa tanda baca → *comma splice* / *run-on*.

      - **Arti:** Aku lelah; oleh karena itu, aku tidur lebih awal.
      - **Kosakata:** *tired* = lelah · *therefore* = oleh karena itu · *go to bed* = tidur
    source: https://owl.purdue.edu/owl/general_writing/punctuation/commas/commas_vs_semicolons.html
  - id: a17
    tier: A
    type: choice
    objective: double
    prompt: Because the bus was late, ____ missed the first class.
    choices: ['so we', 'we', 'but we', 'and we']
    answer: B
    explanation: |
      **Kalimat lengkap:** {C: Because} {S: the bus} {V: was} {O: late}, {S: we} {V: missed} {O: the first class}.

      2 verb, 1 connector (*Because*) → sudah pas. Isian cukup subject: *we*.

      - *so we* / *but we* / *and we* → connector kedua, jadi connector dobel.

      - **Arti:** Karena busnya terlambat, kami ketinggalan kelas pertama.
      - **Kosakata:** *late* = terlambat · *miss* = ketinggalan · *class* = kelas
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: a18
    tier: A
    type: choice
    objective: meaning
    prompt: Hurry up, ____ you will miss the train.
    choices: ['or', 'and']
    answer: A
    explanation: |
      **Kalimat lengkap:** {V: Hurry up}, {C: or} {S: you} {V: will miss} {O: the train}.

      Setelah perintah, *or* berarti **"kalau tidak"** (peringatan).

      - *and* → setelah perintah artinya "maka", jadi kalimatnya berarti "cepatlah, maka kamu akan ketinggalan kereta". Tidak logis.

      - **Arti:** Cepatlah, kalau tidak kamu akan ketinggalan kereta.
      - **Kosakata:** *hurry up* = cepatlah · *miss the train* = ketinggalan kereta
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: a19
    tier: A
    type: choice
    objective: meaning
    prompt: She did not like the food, ____ did her husband.
    choices: ['and', 'but', 'so', 'nor']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: She} {V: did not like} {O: the food}, {C: nor} {V: did} {S: her husband}.

      Dua hal **negatif** (dia tidak suka, suaminya juga tidak) → *nor* (dan juga tidak). Setelah *nor*, urutannya dibalik: auxiliary dulu (*did*), baru subject (*her husband*).

      - *and* / *so* + *did her husband* → maknanya jadi positif ("suaminya suka").
      - *but did her husband* → tidak gramatikal tanpa *not*.

      - **Arti:** Dia tidak menyukai makanannya, dan suaminya juga tidak.
      - **Kosakata:** *nor* = dan juga tidak · *husband* = suami
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: a20
    tier: A
    type: choice
    objective: fanboys
    prompt: Kalimat mana yang **benar**?
    choices: ['The shop was closed, we went home.', 'The shop was closed, however we went home.', 'So the shop was closed, we went home.', 'The shop was closed, so we went home.']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The shop} {V: was closed}, {C: so} {S: we} {V: went} {K: home}.

      Pola FANBOYS: **clause, + connector + clause**.

      - (A) → koma saja, tanpa connector.
      - (B) → *however* bukan connector.
      - (C) → *So* di awal kalimat seperti itu membuat *so* menempel ke clause yang salah. Akibatnya bukan "toko tutup".

      - **Arti:** Tokonya tutup, jadi kami pulang.
      - **Kosakata:** *shop* = toko · *closed* = tutup · *go home* = pulang
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/runonsentences.html

  # ---------------------------------------------------------------- Tier B: format BEPT
  - id: b01
    tier: B
    type: choice
    objective: meaning
    prompt: The Dutch arrived in the Indonesian archipelago in the late 16th century, ____ they eventually controlled much of it.
    choices: ['and', 'but', 'or', 'so that']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The Dutch} {V: arrived} {K: in the Indonesian archipelago in the late 16th century}, {C: and} {S: they} {K: eventually} {V: controlled} {O: much of it}.

      Dua peristiwa yang berurutan (datang, lalu menguasai) → **tambahan / urutan**: *and*.

      - *but* → tidak ada kontras.
      - *or* → bukan pilihan.
      - *so that* → "supaya" (tujuan), dan tense-nya tidak cocok.

      - **Arti:** Belanda tiba di kepulauan Indonesia pada akhir abad ke-16, dan akhirnya mereka menguasai sebagian besar wilayahnya.
      - **Kosakata:** *the Dutch* = bangsa Belanda · *archipelago* = kepulauan · *eventually* = akhirnya · *control* = menguasai
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: b02
    tier: B
    type: choice
    objective: meaning
    prompt: Most plants need sunlight to grow, ____ some fungi can grow in complete darkness.
    choices: ['so', 'but', 'for', 'or']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: Most plants} {V: need} {O: sunlight} {K: to grow}, {C: but} {S: some fungi} {V: can grow} {K: in complete darkness}.

      Butuh cahaya **lawan** bisa tumbuh dalam gelap: kontras → *but*.

      - *so* → akibat. *for* → alasan. *or* → pilihan. Tidak ada yang cocok.

      - **Arti:** Sebagian besar tumbuhan membutuhkan sinar matahari untuk tumbuh, tetapi beberapa jamur dapat tumbuh dalam kegelapan total.
      - **Kosakata:** *sunlight* = sinar matahari · *fungi* (jamak dari *fungus*) = jamur · *complete darkness* = kegelapan total
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: b03
    tier: B
    type: choice
    objective: fanboys
    prompt: The library was quiet, ____ was perfect for studying.
    choices: ['and', 'it', 'so that', 'and it']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The library} {V: was} {O: quiet}, {C: and} {S: it} {V: was} {O: perfect} {K: for studying}.

      Clause kedua punya verb *was*, tapi belum ada subject, dan belum ada connector. Isian harus memberi **dua-duanya**: *and it*.

      - *and* → connector ada, tapi *was* tidak punya subject.
      - *it* → subject ada, tapi tanpa connector (comma splice).
      - *so that it* bisa benar, tapi pilihan *so that* tidak membawa subject.

      - **Arti:** Perpustakaan itu tenang, dan tempatnya sempurna untuk belajar.
      - **Kosakata:** *quiet* = tenang · *perfect* = sempurna · *studying* = belajar
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/runonsentences.html
  - id: b04
    tier: B
    type: choice
    objective: transition
    prompt: The experiment failed several times; ____, the scientists did not give up.
    choices: ['but', 'although', 'because', 'however']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The experiment} {V: failed} {K: several times}; however, {S: the scientists} {V: did not give up}.

      Pola **; ____ ,** adalah tempat untuk **transition**. Maknanya kontras (gagal, tapi tidak menyerah) → *however*.

      - *but* / *although* / *because* → connector, tidak dipakai setelah titik koma dan sebelum koma seperti ini.

      - **Arti:** Eksperimen itu gagal beberapa kali; namun, para ilmuwan tidak menyerah.
      - **Kosakata:** *experiment* = eksperimen · *fail* = gagal · *several times* = beberapa kali · *give up* = menyerah
    source: https://owl.purdue.edu/owl/general_writing/punctuation/commas/commas_vs_semicolons.html
  - id: b05
    tier: B
    type: choice
    objective: meaning
    prompt: Coffee grows well in highland areas, ____ Indonesia has many coffee plantations in the mountains.
    choices: ['so', 'but', 'or', 'yet']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Coffee} {V: grows} {K: well in highland areas}, {C: so} {S: Indonesia} {V: has} {O: many coffee plantations} {K: in the mountains}.

      Kopi tumbuh baik di dataran tinggi → **akibatnya** banyak kebun kopi di pegunungan: *so*.

      - *but* / *yet* → kontras, padahal kedua clause sejalan.
      - *or* → pilihan.

      - **Arti:** Kopi tumbuh dengan baik di daerah dataran tinggi, jadi Indonesia memiliki banyak perkebunan kopi di pegunungan.
      - **Kosakata:** *highland* = dataran tinggi · *area* = daerah · *plantation* = perkebunan · *mountain* = gunung
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: b06
    tier: B
    type: choice
    objective: meaning
    prompt: Students may submit their essays online ____ bring them to the office.
    choices: ['or', 'but', 'so', 'nor']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Students} {V: may submit} {O: their essays} {K: online} {C: or} {V: bring} {O: them} {K: to the office}.

      Dua cara mengumpulkan esai → **pilihan**: *or*.

      - *nor* → hanya untuk makna negatif.
      - *but* / *so* → kontras dan akibat, tidak cocok.

      - **Arti:** Mahasiswa boleh mengumpulkan esai mereka secara daring atau membawanya ke kantor.
      - **Kosakata:** *submit* = mengumpulkan, menyerahkan · *essay* = esai · *online* = daring · *office* = kantor
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: b07
    tier: B
    type: choice
    objective: meaning
    prompt: The new phone is expensive, ____ it is selling very well.
    choices: ['yet', 'so', 'or', 'for']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The new phone} {V: is} {O: expensive}, {C: yet} {S: it} {V: is selling} {K: very well}.

      Mahal **tapi** tetap laku: kontras → *yet* (namun).

      - *so* → akibat. Mahal bukan alasan laku.
      - *for* → alasan ("karena").
      - *or* → pilihan.

      - **Arti:** Ponsel baru itu mahal, namun penjualannya sangat bagus.
      - **Kosakata:** *expensive* = mahal · *sell well* = laku keras
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: b08
    tier: B
    type: choice
    objective: paired
    prompt: The museum is open not only on weekdays ____ on weekends.
    choices: ['and', 'but also', 'or also', 'also']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The museum} {V: is} {O: open} {K: {C: not only} on weekdays {C: but also} on weekends}.

      *not only* selalu berpasangan dengan **but also**.

      - **Arti:** Museum itu buka tidak hanya pada hari kerja, tetapi juga pada akhir pekan.
      - **Kosakata:** *open* = buka · *weekday* = hari kerja · *weekend* = akhir pekan
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: b09
    tier: B
    type: choice
    objective: meaning
    prompt: Komodo dragons can run quickly over short distances, ____ they usually hunt by ambush.
    choices: ['but', 'so', 'or', 'nor']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Komodo dragons} {V: can run} {K: quickly over short distances}, {C: but} {S: they} {K: usually} {V: hunt} {K: by ambush}.

      Bisa berlari cepat, **tetapi** biasanya berburu dengan cara menyergap (tidak mengejar): kontras → *but*.

      - *so* → akibat. *or* → pilihan. *nor* → makna negatif.

      - **Arti:** Komodo dapat berlari cepat dalam jarak pendek, tetapi mereka biasanya berburu dengan cara menyergap.
      - **Kosakata:** *distance* = jarak · *hunt* = berburu · *ambush* = sergapan, penyergapan
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: b10
    tier: B
    type: choice
    objective: transition
    prompt: The price of rice increased sharply; ____, many families had to change their diets.
    choices: ['although', 'because', 'but', 'as a result']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The price} {K: of rice} {V: increased} {K: sharply}; as a result, {S: many families} {V: had to change} {O: their diets}.

      Pola **; ____ ,** butuh **transition**. Harga naik → **akibatnya** pola makan berubah: *as a result*.

      - *although* / *because* / *but* → connector, tidak dipakai di pola ini.

      - **Arti:** Harga beras naik tajam; akibatnya, banyak keluarga harus mengubah pola makan mereka.
      - **Kosakata:** *increase sharply* = naik tajam · *as a result* = akibatnya · *diet* = pola makan
    source: https://owl.purdue.edu/owl/general_writing/punctuation/commas/commas_vs_semicolons.html
  - id: b11
    tier: B
    type: choice
    objective: paired
    prompt: Either the manager ____ her assistant will answer your email.
    choices: ['and', 'nor', 'or', 'but']
    answer: C
    explanation: |
      **Kalimat lengkap:** {C: Either} {S: the manager} {C: or} {S: her assistant} {V: will answer} {O: your email}.

      *Either* selalu berpasangan dengan **or**.

      - *nor* → pasangan *neither*. *and* → pasangan *both*.

      - **Arti:** Manajer atau asistennya akan membalas email Anda.
      - **Kosakata:** *manager* = manajer · *assistant* = asisten · *answer* = menjawab, membalas
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: b12
    tier: B
    type: choice
    objective: meaning
    prompt: The city has grown rapidly, ____ its public transportation has not kept up.
    choices: ['so', 'and so', 'for', 'but']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The city} {V: has grown} {K: rapidly}, {C: but} {S: its public transportation} {V: has not kept up}.

      Kota tumbuh pesat, **tetapi** transportasinya tertinggal: kontras → *but*.

      - *so* / *and so* → akibat. Tertinggalnya transportasi bukan akibat yang logis dari pertumbuhan.
      - *for* → alasan.

      - **Arti:** Kota itu tumbuh dengan pesat, tetapi transportasi umumnya tidak mampu mengimbangi.
      - **Kosakata:** *grow rapidly* = tumbuh pesat · *public transportation* = transportasi umum · *keep up* = mengimbangi
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: b13
    tier: B
    type: choice
    objective: meaning
    prompt: Bats are mammals, ____ they can fly like birds.
    choices: ['so', 'or', 'for', 'yet']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: Bats} {V: are} {O: mammals}, {C: yet} {S: they} {V: can fly} {K: like birds}.

      Mamalia biasanya tidak terbang, **namun** kelelawar bisa: kontras → *yet*.

      - *so* → akibat. Terbang bukan akibat dari menjadi mamalia.
      - *for* → alasan. *or* → pilihan.

      - **Arti:** Kelelawar adalah mamalia, namun mereka bisa terbang seperti burung.
      - **Kosakata:** *bat* = kelelawar · *mammal* = mamalia · *fly* = terbang
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: b14
    tier: B
    type: choice
    objective: paired
    prompt: He did not call me, ____ did he send a message.
    choices: ['nor', 'or', 'but', 'so']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: He} {V: did not call} {O: me}, {C: nor} {V: did} {S: he} {V: send} {O: a message}.

      Dua hal **negatif** → *nor*. Setelah *nor*, auxiliary (*did*) pindah ke depan subject (*he*). Pola *nor did he* adalah tanda khas jawaban ini.

      - *or* / *but* / *so* tidak memicu pembalikan *did he*.

      - **Arti:** Dia tidak meneleponku, dan dia juga tidak mengirim pesan.
      - **Kosakata:** *call* = menelepon · *send* = mengirim · *message* = pesan
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: b15
    tier: B
    type: choice
    objective: transition
    prompt: The flight was delayed for three hours. ____, the airline gave the passengers free meals.
    choices: ['Because', 'Although', 'Consequently', 'Despite']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The flight} {V: was delayed} {K: for three hours}. Consequently, {S: the airline} {V: gave} {O: the passengers free meals}.

      Kalimat pertama ditutup titik, jadi kalimat kedua diawali **transition**. Tertunda → **akibatnya** diberi makan gratis: *Consequently*.

      - *Because* / *Although* → connector, membuat kalimat kedua tidak lengkap.
      - *Despite* → preposition, harus diikuti noun.

      - **Arti:** Penerbangan itu tertunda selama tiga jam. Akibatnya, maskapai memberi para penumpang makanan gratis.
      - **Kosakata:** *flight* = penerbangan · *delay* = menunda · *consequently* = akibatnya · *airline* = maskapai · *passenger* = penumpang
    source: https://owl.purdue.edu/owl/general_writing/punctuation/commas/commas_vs_semicolons.html
  - id: b16
    tier: B
    type: choice
    style: error
    objective: double
    prompt: '[[Although]] the [[weather]] was hot, [[but]] we [[played]] football outside.'
    answer: C
    explanation: |
      **Bedah kalimat:** {C: Although} {S: the weather} {V: was} {O: hot}, {X: but} {S: we} {V: played} {O: football} {K: outside}.

      2 verb hanya butuh 1 connector. *Although* + *but* = connector dobel. Buang *but*.

      - **Perbaikan:** {C: Although} {S: the weather} {V: was} {O: hot}, {S: we} {V: played} {O: football} {K: outside}.
      - **Arti:** Meskipun cuacanya panas, kami bermain sepak bola di luar.
      - **Kosakata:** *although* = meskipun · *weather* = cuaca · *outside* = di luar
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: b17
    tier: B
    type: choice
    style: error
    objective: transition
    prompt: 'Rina [[wanted]] to join the trip, [[however]] she [[had]] to [[work]] that day.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: Rina} {V: wanted} {O: to join the trip}, {X: however} {S: she} {V: had to work} {K: that day}.

      Dua clause disambung koma + *however*. *however* bukan connector, jadi ini *comma splice*. Ganti dengan *but*, atau pakai titik koma.

      - **Perbaikan:** {S: Rina} {V: wanted} {O: to join the trip}, {C: but} {S: she} {V: had to work} {K: that day}.
      - **Arti:** Rina ingin ikut perjalanan itu, tetapi dia harus bekerja hari itu.
      - **Kosakata:** *join* = ikut, bergabung · *trip* = perjalanan · *have to* = harus
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/runonsentences.html
  - id: b18
    tier: B
    type: choice
    style: error
    objective: double
    prompt: '[[Because]] the road [[was]] flooded, [[so]] the buses [[stopped]] running.'
    answer: C
    explanation: |
      **Bedah kalimat:** {C: Because} {S: the road} {V: was flooded}, {X: so} {S: the buses} {V: stopped} {O: running}.

      *Because* (sebab) dan *so* (akibat) dipakai bersamaan. Dalam bahasa Indonesia "karena..., maka..." terdengar wajar, tapi di bahasa Inggris ini connector dobel.

      - **Perbaikan:** {C: Because} {S: the road} {V: was flooded}, {S: the buses} {V: stopped} {O: running}.
      - **Arti:** Karena jalannya banjir, bus-bus berhenti beroperasi.
      - **Kosakata:** *flooded* = kebanjiran · *stop running* = berhenti beroperasi
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: b19
    tier: B
    type: choice
    style: error
    objective: paired
    prompt: '[[Both]] the students [[or]] the teachers [[were]] [[invited]] to the ceremony.'
    answer: B
    explanation: |
      **Bedah kalimat:** {C: Both} {S: the students} {X: or} {S: the teachers} {V: were invited} {K: to the ceremony}.

      *Both* berpasangan dengan **and**, bukan *or*.

      - **Perbaikan:** {C: Both} {S: the students} {C: and} {S: the teachers} {V: were invited} {K: to the ceremony}.
      - **Arti:** Baik para siswa maupun para guru diundang ke upacara itu.
      - **Kosakata:** *invite* = mengundang · *ceremony* = upacara
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: b20
    tier: B
    type: choice
    style: error
    objective: paired
    prompt: 'Neither my [[father]] [[or]] my mother [[has]] [[visited]] Lombok.'
    answer: B
    explanation: |
      **Bedah kalimat:** {C: Neither} {S: my father} {X: or} {S: my mother} {V: has visited} {O: Lombok}.

      *Neither* berpasangan dengan **nor**.

      - **Perbaikan:** {C: Neither} {S: my father} {C: nor} {S: my mother} {V: has visited} {O: Lombok}.
      - **Arti:** Baik ayahku maupun ibuku belum pernah mengunjungi Lombok.
      - **Kosakata:** *neither...nor* = baik...maupun...tidak · *visit* = mengunjungi
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: b21
    tier: B
    type: choice
    style: error
    objective: meaning
    prompt: 'The hotel [[was]] expensive, [[so]] the rooms [[were]] [[small]] and dirty.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The hotel} {V: was} {O: expensive}, {X: so} {S: the rooms} {V: were} {O: small and dirty}.

      Strukturnya benar, tapi **maknanya** salah. Hotel mahal tidak menyebabkan kamar kecil dan kotor. Seharusnya kontras: mahal **tetapi** kamarnya kecil dan kotor.

      - **Perbaikan:** {S: The hotel} {V: was} {O: expensive}, {C: but} {S: the rooms} {V: were} {O: small and dirty}.
      - **Arti:** Hotel itu mahal, tetapi kamarnya kecil dan kotor.
      - **Kosakata:** *expensive* = mahal · *small* = kecil · *dirty* = kotor
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: b22
    tier: B
    type: choice
    style: error
    objective: paired
    prompt: 'The program [[is]] [[not only]] free [[and]] [[also]] easy to join.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The program} {V: is} {O: {C: not only} free {X: and} also easy} {K: to join}.

      *not only* harus berpasangan dengan **but also**, bukan *and also*.

      - **Perbaikan:** {S: The program} {V: is} {O: {C: not only} free {C: but also} easy} {K: to join}.
      - **Arti:** Program itu tidak hanya gratis, tetapi juga mudah untuk diikuti.
      - **Kosakata:** *free* = gratis · *easy* = mudah · *join* = bergabung, mengikuti
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: b23
    tier: B
    type: choice
    style: error
    objective: transition
    prompt: 'The concert [[was]] cancelled [[because]] it [[rained]] all day, [[therefore]] many fans were disappointed.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The concert} {V: was cancelled} {C: because} {S: it} {V: rained} {K: all day}, {X: therefore} {S: many fans} {V: were} {O: disappointed}.

      Ada 3 verb (*was cancelled*, *rained*, *were*), jadi butuh 2 connector. Yang ada hanya *because*. *therefore* bukan connector.

      - **Perbaikan:** … {K: all day}, {C: so} {S: many fans} {V: were} {O: disappointed}.
      - **Arti:** Konser dibatalkan karena hujan sepanjang hari, jadi banyak penggemar kecewa.
      - **Kosakata:** *cancel* = membatalkan · *all day* = sepanjang hari · *fan* = penggemar · *disappointed* = kecewa
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/runonsentences.html
  - id: b24
    tier: B
    type: choice
    style: error
    objective: paired
    prompt: 'Either you [[finish]] the report [[today]] [[nor]] you [[explain]] the delay to the manager.'
    answer: C
    explanation: |
      **Bedah kalimat:** {C: Either} {S: you} {V: finish} {O: the report} {K: today} {X: nor} {S: you} {V: explain} {O: the delay} {K: to the manager}.

      *Either* berpasangan dengan **or**.

      - **Perbaikan:** {C: Either} {S: you} {V: finish} {O: the report} {K: today} {C: or} {S: you} {V: explain} {O: the delay} {K: to the manager}.
      - **Arti:** Kamu harus menyelesaikan laporan hari ini, atau menjelaskan keterlambatannya kepada manajer.
      - **Kosakata:** *report* = laporan · *explain* = menjelaskan · *delay* = keterlambatan
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: b25
    tier: B
    type: choice
    style: error
    objective: double
    prompt: '[[Although]] he [[is]] very [[young]], [[and]] he leads a large team.'
    answer: D
    explanation: |
      **Bedah kalimat:** {C: Although} {S: he} {V: is} {O: very young}, {X: and} {S: he} {V: leads} {O: a large team}.

      2 verb, tapi ada 2 connector (*Although*, *and*). Buang *and*.

      - **Perbaikan:** {C: Although} {S: he} {V: is} {O: very young}, {S: he} {V: leads} {O: a large team}.
      - **Arti:** Meskipun dia sangat muda, dia memimpin tim yang besar.
      - **Kosakata:** *young* = muda · *lead* = memimpin · *team* = tim
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html

  # ---------------------------------------------------------------- Tier C: kalimat panjang & jebakan
  - id: c01
    tier: C
    type: choice
    objective: meaning
    prompt: Volcanic soil is extremely fertile, ____ many farmers in Java live near active volcanoes despite the danger.
    choices: ['which', 'so', 'because', 'however']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: Volcanic soil} {V: is} {O: extremely fertile}, {C: so} {S: many farmers} {K: in Java} {V: live} {K: near active volcanoes} {K: despite the danger}.

      Tanah subur → **akibatnya** petani tinggal dekat gunung api: *so*. *despite the danger* hanya prepositional phrase, bukan clause.

      - *which* → akan menjadi adjective clause yang butuh *which* sebagai bagian clause (*which* tidak cocok di depan subject baru *many farmers*).
      - *because* → makna terbalik: tanah subur bukan disebabkan petani.
      - *however* → bukan connector.

      - **Arti:** Tanah vulkanik sangat subur, jadi banyak petani di Jawa tinggal di dekat gunung api aktif meskipun berbahaya.
      - **Kosakata:** *volcanic soil* = tanah vulkanik · *fertile* = subur · *farmer* = petani · *despite* = meskipun · *danger* = bahaya
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: c02
    tier: C
    type: choice
    style: error
    objective: transition
    prompt: 'The Wallace Line [[separates]] the animals of Asia [[from]] those of Australia, [[therefore]] Bali and Lombok have [[very]] different wildlife.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The Wallace Line} {V: separates} {O: the animals of Asia} {K: from those of Australia}, {X: therefore} {S: Bali and Lombok} {V: have} {O: very different wildlife}.

      Dua clause dengan koma + *therefore*. *therefore* bukan connector, jadi ini *comma splice*. Pakai *so*, atau ganti koma dengan titik koma.

      - **Perbaikan:** … {K: from those of Australia}, {C: so} {S: Bali and Lombok} {V: have} {O: very different wildlife}.
      - **Arti:** Garis Wallace memisahkan hewan-hewan Asia dari hewan-hewan Australia, jadi Bali dan Lombok memiliki satwa liar yang sangat berbeda.
      - **Kosakata:** *separate* = memisahkan · *those of* = yang dari (menggantikan *the animals*) · *wildlife* = satwa liar
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/runonsentences.html
  - id: c03
    tier: C
    type: choice
    objective: meaning
    prompt: The first artificial satellite was launched in 1957, ____ only twelve years later humans walked on the Moon.
    choices: ['so', 'and', 'or', 'nor']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The first artificial satellite} {V: was launched} {K: in 1957}, {C: and} {K: only twelve years later} {S: humans} {V: walked} {K: on the Moon}.

      Dua peristiwa sejarah yang berurutan → *and*. Keterangan waktu *only twelve years later* boleh berada di antara connector dan subject.

      - *so* → akibat langsung. Pendaratan di Bulan bukan akibat sederhana dari peluncuran satelit.
      - *or* → pilihan. *nor* → makna negatif.

      - **Arti:** Satelit buatan pertama diluncurkan pada tahun 1957, dan hanya dua belas tahun kemudian manusia berjalan di Bulan.
      - **Kosakata:** *artificial satellite* = satelit buatan · *launch* = meluncurkan · *later* = kemudian · *Moon* = Bulan
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: c04
    tier: C
    type: choice
    objective: paired
    prompt: Neither the high cost ____ the long journey discouraged the pilgrims from traveling.
    choices: ['or', 'and', 'but', 'nor']
    answer: D
    explanation: |
      **Kalimat lengkap:** {C: Neither} {S: the high cost} {C: nor} {S: the long journey} {V: discouraged} {O: the pilgrims} {K: from traveling}.

      *Neither* di awal → pasangannya **nor**. Subject-nya panjang, tapi polanya tetap.

      - **Arti:** Baik biaya yang tinggi maupun perjalanan yang panjang tidak menyurutkan niat para peziarah untuk bepergian.
      - **Kosakata:** *cost* = biaya · *journey* = perjalanan · *discourage* = menyurutkan niat · *pilgrim* = peziarah, jemaah
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: c05
    tier: C
    type: choice
    style: error
    objective: double
    prompt: '[[While]] some scientists [[support]] the theory, [[but]] others [[reject]] it completely.'
    answer: C
    explanation: |
      **Bedah kalimat:** {C: While} {S: some scientists} {V: support} {O: the theory}, {X: but} {S: others} {V: reject} {O: it} {K: completely}.

      *While* di sini artinya "sementara/sedangkan" (kontras), dan *but* juga kontras. 2 verb + 2 connector = connector dobel.

      - **Perbaikan:** {C: While} {S: some scientists} {V: support} {O: the theory}, {S: others} {V: reject} {O: it} {K: completely}.
      - **Arti:** Sementara sebagian ilmuwan mendukung teori itu, ilmuwan lain menolaknya sepenuhnya.
      - **Kosakata:** *while* = sementara, sedangkan · *support* = mendukung · *theory* = teori · *reject* = menolak · *completely* = sepenuhnya
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: c06
    tier: C
    type: choice
    objective: transition
    prompt: The company lost money for three years in a row; ____, it decided to close several branches.
    choices: ['therefore', 'although', 'but', 'because of']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The company} {V: lost} {O: money} {K: for three years in a row}; therefore, {S: it} {V: decided} {O: to close several branches}.

      Pola **; ____ ,** → transition. Rugi → **akibatnya** menutup cabang: *therefore*.

      - *although* / *but* → connector, dan maknanya kontras.
      - *because of* → preposition, harus diikuti noun.

      - **Arti:** Perusahaan itu merugi tiga tahun berturut-turut; oleh karena itu, perusahaan memutuskan untuk menutup beberapa cabang.
      - **Kosakata:** *lose money* = merugi · *in a row* = berturut-turut · *decide* = memutuskan · *branch* = cabang
    source: https://owl.purdue.edu/owl/general_writing/punctuation/commas/commas_vs_semicolons.html
  - id: c07
    tier: C
    type: choice
    objective: meaning
    prompt: Mangrove forests protect coastlines from erosion, ____ they also provide habitats for many fish species.
    choices: ['and', 'but so', 'or', 'for']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Mangrove forests} {V: protect} {O: coastlines} {K: from erosion}, {C: and} {S: they} {K: also} {V: provide} {O: habitats} {K: for many fish species}.

      Dua manfaat mangrove → **tambahan**: *and*. Kata *also* di clause kedua jadi petunjuk.

      - *but so* → dua connector sekaligus.
      - *or* → pilihan. *for* → alasan ("karena"), tidak logis.

      - **Arti:** Hutan mangrove melindungi garis pantai dari erosi, dan juga menyediakan habitat bagi banyak spesies ikan.
      - **Kosakata:** *mangrove forest* = hutan bakau · *protect* = melindungi · *coastline* = garis pantai · *erosion* = erosi, pengikisan · *provide* = menyediakan
    source: https://owl.purdue.edu/owl/general_writing/punctuation/sentence_punctuation_patterns.html
  - id: c08
    tier: C
    type: choice
    style: error
    objective: transition
    prompt: 'The research [[was]] expensive [[and]] [[time-consuming]], [[nevertheless]] the results were worth it.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The research} {V: was} {O: expensive and time-consuming}, {X: nevertheless} {S: the results} {V: were} {O: worth it}.

      *and* di sini hanya menghubungkan dua adjective, jadi benar. Tapi antar-clause hanya ada koma + *nevertheless*, yang bukan connector.

      - **Perbaikan:** … {O: expensive and time-consuming}; nevertheless, {S: the results} {V: were} {O: worth it}.
      - **Arti:** Penelitian itu mahal dan memakan waktu; meskipun begitu, hasilnya sepadan.
      - **Kosakata:** *research* = penelitian · *time-consuming* = memakan waktu · *nevertheless* = meskipun begitu · *worth it* = sepadan
    source: https://owl.purdue.edu/owl/general_writing/punctuation/commas/commas_vs_semicolons.html
  - id: c09
    tier: C
    type: choice
    objective: paired
    prompt: Students can either live in the dormitory ____ rent a room near campus.
    choices: ['and', 'nor', 'but also', 'or']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: Students} {V: can} {C: either} {V: live} {K: in the dormitory} {C: or} {V: rent} {O: a room} {K: near campus}.

      *either* bisa diletakkan di tengah kalimat, dan pasangannya tetap **or**.

      - **Arti:** Mahasiswa bisa tinggal di asrama atau menyewa kamar di dekat kampus.
      - **Kosakata:** *dormitory* = asrama · *rent* = menyewa · *near* = dekat
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: c10
    tier: C
    type: choice
    style: error
    objective: paired
    prompt: 'Not only [[did]] the flood [[destroy]] houses, [[and]] it [[also]] damaged the rice fields.'
    answer: C
    explanation: |
      **Bedah kalimat:** {C: Not only} {V: did} {S: the flood} {V: destroy} {O: houses}, {X: and} {S: it} {K: also} {V: damaged} {O: the rice fields}.

      *Not only* di awal kalimat membuat urutannya terbalik (*did the flood destroy*), dan itu benar. Pasangannya harus **but**: *but it also damaged*.

      - **Perbaikan:** … {O: houses}, {C: but} {S: it} {K: also} {V: damaged} {O: the rice fields}.
      - **Arti:** Banjir itu tidak hanya menghancurkan rumah-rumah, tetapi juga merusak sawah.
      - **Kosakata:** *flood* = banjir · *destroy* = menghancurkan · *damage* = merusak · *rice field* = sawah
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: c11
    tier: C
    type: choice
    objective: transition
    prompt: The population of the city is growing quickly, ____ housing prices continue to rise.
    choices: ['and as a result', 'as a result', 'because', 'despite']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The population} {K: of the city} {V: is growing} {K: quickly}, {C: and} as a result {S: housing prices} {V: continue} {O: to rise}.

      *as a result* adalah transition, bukan connector. Supaya dua clause sah disambung koma, perlu *and* di depannya.

      - *as a result* saja → comma splice.
      - *because* → makna terbalik: harga naik tidak menyebabkan penduduk bertambah.
      - *despite* → preposition, tidak bisa diikuti clause.

      - **Arti:** Penduduk kota itu bertambah dengan cepat, dan akibatnya harga rumah terus naik.
      - **Kosakata:** *population* = penduduk · *grow* = bertambah · *housing price* = harga rumah · *rise* = naik
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/runonsentences.html
  - id: c12
    tier: C
    type: choice
    objective: transition
    prompt: The bridge was designed to withstand strong earthquakes; ____, it suffered only minor damage in the last one.
    choices: ['otherwise', 'consequently', 'although', 'instead of']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The bridge} {V: was designed} {O: to withstand strong earthquakes}; consequently, {S: it} {V: suffered} {O: only minor damage} {K: in the last one}.

      Dirancang tahan gempa → **akibatnya** kerusakannya ringan: *consequently*.

      - *otherwise* → "kalau tidak". Maknanya tidak cocok.
      - *although* → connector, tidak dipakai di pola *; ____ ,*.
      - *instead of* → preposition.

      - **Arti:** Jembatan itu dirancang untuk menahan gempa kuat; akibatnya, jembatan itu hanya mengalami kerusakan ringan pada gempa terakhir.
      - **Kosakata:** *design* = merancang · *withstand* = menahan · *suffer* = mengalami · *minor damage* = kerusakan ringan
    source: https://owl.purdue.edu/owl/general_writing/punctuation/commas/commas_vs_semicolons.html

---

# Connector: Coordinate & Transition

Modul #1 mengajarkan rumus **verb utama = connector + 1**. Modul ini membahas connector paling dasar,
yaitu **coordinating conjunction (FANBOYS)**, dan "penipunya": kata seperti *however* dan
*therefore* yang artinya mirip connector tapi **bukan connector**.

| Label | Di modul ini dipakai untuk |
|---|---|
| {S: S} | Subject |
| {V: V} | Verb utama |
| {O: O} | Object / pelengkap |
| {C: C} | Connector (FANBOYS, *because*, *although*, pasangan *both...and*) |
| {K: K} | Keterangan |
| {X: X} | Bagian yang salah |

Transition seperti *however* dan *therefore* sengaja **tidak diberi label C**, karena memang bukan
connector.

## Di BEPT muncul seperti ini

**Structure:**

> The library was quiet, ____ was perfect for studying.
>
> (A) and · (B) it · (C) so that · (D) and it

{S: The library} {V: was} {O: quiet}, {C: and} {S: it} {V: was} {O: perfect} {K: for studying}.

Clause kedua punya verb (*was*), tapi belum punya subject dan belum ada connector. Isian harus
memberi **keduanya**. Jawabannya **(D) and it**.

*Arti: Perpustakaan itu tenang, dan tempatnya sempurna untuk belajar.*

**Written Expression:**

> *Because* (A) the road *was* (B) flooded, *so* (C) the buses *stopped* (D) running.

{C: Because} {S: the road} {V: was flooded}, {X: so} {S: the buses} {V: stopped} {O: running}.

2 verb tapi 2 connector. Jawabannya **(C)**.

*Arti: Karena jalannya banjir, bus-bus berhenti beroperasi.*

## FANBOYS: tujuh coordinating conjunction

```text
clause  ,  FANBOYS  clause
It rained,   so     we stayed home.
```

| Connector | Makna | Contoh | Arti |
|---|---|---|---|
| **f**or | alasan (formal) | {S: He} {V: stayed}, {C: for} {S: he} {V: was} {O: sick}. | Dia tinggal, karena dia sakit. |
| **a**nd | tambahan | {S: She} {V: sings}, {C: and} {S: he} {V: plays}. | Dia bernyanyi, dan dia bermain musik. |
| **n**or | tambahan negatif | {S: He} {V: didn't call}, {C: nor} {V: did} {S: he} {V: write}. | Dia tidak menelepon, dan juga tidak menulis. |
| **b**ut | kontras | {S: It} {V: was} {O: cheap}, {C: but} {S: it} {V: broke}. | Murah, tapi rusak. |
| **o**r | pilihan / "kalau tidak" | {V: Hurry}, {C: or} {S: you} {V: will be} {O: late}. | Cepat, kalau tidak kamu terlambat. |
| **y**et | kontras (= but) | {S: He} {V: is} {O: rich}, {C: yet} {S: he} {V: is} {O: unhappy}. | Dia kaya, namun tidak bahagia. |
| **s**o | akibat | {S: I} {V: was} {O: tired}, {C: so} {S: I} {V: slept}. | Aku lelah, jadi aku tidur. |

> [!TIP]
> Untuk soal makna, tentukan dulu hubungan kedua clause: **sejalan** (and, so), **berlawanan**
> (but, yet), **pilihan** (or), atau **alasan** (for). Dengan begitu, sebagian besar pilihan langsung
> gugur.

> [!WARNING]
> Setelah **nor** (dan setelah *neither* di awal kalimat), urutannya dibalik: **auxiliary + subject**.
> *He didn't call, nor **did he** write.*

## Transition bukan connector

Kata-kata ini artinya mirip connector, tapi **tidak bisa** menyambung dua clause hanya dengan koma:

| Transition | Arti | Mirip connector |
|---|---|---|
| however, nevertheless | namun, meskipun begitu | but |
| therefore, consequently, as a result, thus | oleh karena itu, akibatnya | so |
| moreover, furthermore, in addition | selain itu | and |
| otherwise | kalau tidak | or |

Pola tanda baca yang benar:

```text
✅  Clause 1 ;  however ,  clause 2 .
✅  Clause 1 .  However ,  clause 2 .
✅  Clause 1 ,  but        clause 2 .
❌  Clause 1 ,  however ,  clause 2 .      ← comma splice
```

| ❌ Salah | ✅ Benar |
|---|---|
| {S: It} {V: rained}, {X: therefore} {S: we} {V: stayed}. | {S: It} {V: rained}; therefore, {S: we} {V: stayed}. |
| {S: It} {V: rained}, {X: however} {S: we} {V: went out}. | {S: It} {V: rained}, {C: but} {S: we} {V: went out}. |

*Arti: Hujan; oleh karena itu kami tetap di rumah · Hujan, tetapi kami keluar.*

> [!TIP]
> Di soal Structure, pola **"; ____ ,"** hampir selalu meminta **transition** (however, therefore,
> consequently). Pilihan berupa connector (*but, because, although*) atau preposition (*despite,
> because of*) di posisi itu salah.

## Connector dobel

Satu sambungan cukup **satu** connector. Kebiasaan bahasa Indonesia ("karena..., maka...",
"meskipun..., tetapi...") sering terbawa:

| ❌ Salah (gaya Indonesia) | ✅ Benar |
|---|---|
| {C: Although} {S: it} {V: was} {O: hot}, {X: but} {S: we} {V: played}. | {C: Although} {S: it} {V: was} {O: hot}, {S: we} {V: played}. |
| {C: Because} {S: the road} {V: flooded}, {X: so} {S: buses} {V: stopped}. | {C: Because} {S: the road} {V: flooded}, {S: buses} {V: stopped}. |
| {C: While} {S: some} {V: agree}, {X: but} {S: others} {V: disagree}. | {C: While} {S: some} {V: agree}, {S: others} {V: disagree}. |

*Arti: Meskipun panas, kami bermain · Karena jalan banjir, bus berhenti · Sementara sebagian setuju,
yang lain tidak.*

## Pasangan tetap (correlative conjunction)

| Pasangan | Arti | Contoh |
|---|---|---|
| both ... **and** | baik ... maupun | {C: Both} {S: Ani} {C: and} {S: Budi} {V: came}. |
| either ... **or** | ... atau ... | {C: Either} {S: Ani} {C: or} {S: Budi} {V: will come}. |
| neither ... **nor** | baik ... maupun ... tidak | {C: Neither} {S: Ani} {C: nor} {S: Budi} {V: came}. |
| not only ... **but also** | tidak hanya ... tetapi juga | {S: She} {V: speaks} {O: {C: not only} English {C: but also} Japanese}. |

Pasangan yang **sering ditukar** di soal Written Expression: *both...or*, *either...nor*,
*neither...or*, *not only...and also*. Semuanya salah.

> [!TIP]
> Begitu melihat *both / either / neither / not only* di kalimat, langsung cari pasangannya. Kalau
> pasangannya salah, itulah jawabannya.

## Alur mengerjakan soal

```mermaid
flowchart TD
  A["Hitung verb dan connector"] --> B{"Verb = connector + 1?"}
  B -->|connector kurang| C["Pilih yang membawa connector (FANBOYS + S kalau perlu)"]
  B -->|connector lebih| D["Cari connector dobel: although...but, because...so"]
  B -->|pas| E{"Ada both / either / neither / not only?"}
  E -->|ya| F["Cek pasangannya"]
  E -->|tidak| G{"Ada however / therefore setelah koma?"}
  G -->|ya| H["Comma splice: itu yang salah"]
  G -->|tidak| I["Cek makna: tambahan, kontras, akibat, pilihan"]
```

## Ringkasan satu layar

| Cek | Aturan |
|---|---|
| FANBOYS | for, and, nor, but, or, yet, so · pola: clause, + FANBOYS + clause |
| Makna | and = tambahan · but/yet = kontras · so = akibat · or = pilihan · for = alasan |
| Transition | however, therefore, moreover... bukan connector · pakai **;** atau titik |
| Comma splice | dua clause + koma saja (atau koma + however) = salah |
| Connector dobel | although...but ❌ · because...so ❌ |
| Pasangan | both–and · either–or · neither–nor · not only–but also |
| nor | diikuti auxiliary + subject: *nor did he* |

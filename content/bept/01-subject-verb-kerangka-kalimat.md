---
format: 1
id: bept-subject-verb
course:
  slug: bept
  title: BEPT
  description: Persiapan Brawijaya English Proficiency Test (format TOEFL ITP) — Structure & Written Expression, Reading, Listening.
title: 'Subject & Verb: Kerangka Kalimat'
summary: Setiap clause butuh tepat satu subject dan satu verb. Cara cepat mendeteksi kalimat yang kurang subject, kurang verb, atau kelebihan clause tanpa connector.
order: 1
version: 4
status: draft
updated: '2026-12-08'
quiz:
  A: 15
  B: 10
  C: 7
objectives:
  - id: core
    text: Memastikan setiap clause punya satu subject dan satu verb utama
  - id: connector
    text: 'Menghitung clause: jumlah verb = jumlah connector + 1'
  - id: not-verb
    text: Mengenali bentuk yang bukan verb utama (V-ing, to V, V3 tanpa auxiliary)
  - id: not-subject
    text: Mengenali yang tidak bisa jadi subject (prepositional phrase, adverb) dan double subject
  - id: v2-v3
    text: Membedakan V2 (verb utama) dan V3 (keterangan) yang sama-sama berakhiran -ed
sources:
  - title: ETS — TOEFL ITP Test Content (Structure and Written Expression)
    url: https://www.ets.org/toefl/itp/test-content.html
  - title: ETS — TOEFL ITP Level 1 Sample Questions, Section 2
    url: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - title: Purdue OWL — Grammar
    url: https://owl.purdue.edu/owl/general_writing/grammar/index.html
questions:
  # ---------------------------------------------------------------- Tier A: diagnosis kalimat
  - id: a01
    tier: A
    type: choice
    objective: core
    prompt: 'Diagnosis kalimat ini: *Grows quickly in warm, wet climates.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: A
    explanation: |
      **Bedah kalimat:** {V: Grows} {K: quickly in warm, wet climates}.

      Verb-nya ada, yaitu *grows* (tumbuh). Tapi **apa** yang tumbuh? Tidak ada subject.

      - **Perbaikan:** {S: Rice} {V: grows} {K: quickly in warm, wet climates}.
      - **Arti:** Padi tumbuh dengan cepat di iklim yang hangat dan basah.
      - **Kosakata:** *grow* = tumbuh · *quickly* = dengan cepat · *warm* = hangat · *wet* = basah · *climate* = iklim
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a02
    tier: A
    type: choice
    objective: core
    prompt: 'Diagnosis kalimat ini: *The tallest building in the city since 1990.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The tallest building} {K: in the city} {K: since 1990}.

      Subject-nya ada (*the tallest building*), tapi tidak ada kata kerja. Gedung itu **kenapa**?

      - **Perbaikan:** {S: The tallest building} {K: in the city} {V: has been} {O: a hotel} {K: since 1990}.
      - **Arti:** Gedung tertinggi di kota itu telah menjadi hotel sejak 1990.
      - **Kosakata:** *tallest* = paling tinggi · *building* = gedung · *since* = sejak
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a03
    tier: A
    type: choice
    objective: connector
    prompt: 'Diagnosis kalimat ini: *The students finished the project they presented it on Friday.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The students} {V: finished} {O: the project} {S: they} {V: presented} {O: it} {K: on Friday}.

      Ada **2 verb** (*finished*, *presented*) tapi **0 connector**. Rumusnya: verb = connector + 1, jadi 2 verb butuh 1 connector.

      - **Perbaikan:** {S: The students} {V: finished} {O: the project}, {C: and} {S: they} {V: presented} {O: it} {K: on Friday}.
      - **Arti:** Para mahasiswa menyelesaikan proyek itu, dan mereka mempresentasikannya pada hari Jumat.
      - **Kosakata:** *finish* = menyelesaikan · *present* = mempresentasikan
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a04
    tier: A
    type: choice
    objective: connector
    prompt: 'Diagnosis kalimat ini: *Because the road was closed, the bus took a longer route.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: D
    explanation: |
      **Bedah kalimat:** {C: Because} {S: the road} {V: was closed}, {S: the bus} {V: took} {O: a longer route}.

      2 verb (*was closed*, *took*) dan 1 connector (*because*): 2 = 1 + 1, jadi kerangkanya pas.

      - **Arti:** Karena jalannya ditutup, bus itu mengambil rute yang lebih panjang.
      - **Kosakata:** *closed* = ditutup · *took* (V2 dari *take*) = mengambil · *route* = rute, jalur
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a05
    tier: A
    type: choice
    objective: not-subject
    prompt: 'Diagnosis kalimat ini: *In the summer is the busiest season for hotels.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: A
    explanation: |
      **Bedah kalimat:** {K: In the summer} {V: is} {O: the busiest season} {K: for hotels}.

      *In the summer* diawali preposition *in*, jadi itu **keterangan waktu**, bukan subject. Prepositional phrase tidak pernah bisa jadi subject.

      - **Perbaikan:** {S: Summer} {V: is} {O: the busiest season} {K: for hotels}.
      - **Arti:** Musim panas adalah musim tersibuk bagi hotel.
      - **Kosakata:** *summer* = musim panas · *busiest* = paling sibuk · *season* = musim
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a06
    tier: A
    type: choice
    objective: not-verb
    prompt: 'Diagnosis kalimat ini: *The scientist studying the samples in the laboratory.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The scientist} {X: studying} {O: the samples} {K: in the laboratory}.

      *studying* (V-ing) **tanpa** *is/are/was/were* bukan verb utama, hanya berarti "yang sedang meneliti". Kalimatnya belum punya verb.

      - **Perbaikan:** {S: The scientist} {V: is studying} {O: the samples} {K: in the laboratory}.
      - **Arti:** Ilmuwan itu sedang meneliti sampel-sampel di laboratorium.
      - **Kosakata:** *scientist* = ilmuwan · *study* = mempelajari, meneliti · *sample* = sampel, contoh
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a07
    tier: A
    type: choice
    objective: not-subject
    prompt: 'Diagnosis kalimat ini: *My brother he works at a hospital in Malang.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: C
    explanation: |
      **Bedah kalimat:** {S: My brother} {X: he} {V: works} {K: at a hospital in Malang}.

      Verb-nya hanya satu (*works*), tapi subject-nya dua: *My brother* dan *he*. Ini **double subject**; dalam bahasa Inggris tidak boleh mengulang subject dengan pronoun.

      - **Perbaikan:** {S: My brother} {V: works} {K: at a hospital in Malang}.
      - **Arti:** Kakak/adik laki-lakiku bekerja di sebuah rumah sakit di Malang.
      - **Kosakata:** *brother* = saudara laki-laki · *work* = bekerja · *hospital* = rumah sakit
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a08
    tier: A
    type: choice
    objective: core
    prompt: 'Diagnosis kalimat ini: *Studying with a partner makes new vocabulary easier to remember.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: D
    explanation: |
      **Bedah kalimat:** {S: Studying with a partner} {V: makes} {O: new vocabulary easier to remember}.

      Subject-nya **gerund** (V-ing yang berfungsi sebagai kata benda): *Studying with a partner* = "belajar bersama teman". Verb-nya *makes*. Lengkap.

      - **Arti:** Belajar bersama teman membuat kosakata baru lebih mudah diingat.
      - **Kosakata:** *partner* = rekan, pasangan · *vocabulary* = kosakata · *easier* = lebih mudah · *remember* = mengingat
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a09
    tier: A
    type: choice
    objective: core
    prompt: 'Diagnosis kalimat ini: *Was discovered in 1928 by Alexander Fleming.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: A
    explanation: |
      **Bedah kalimat:** {V: Was discovered} {K: in 1928} {K: by Alexander Fleming}.

      Verb pasif *was discovered* (ditemukan) ada, tapi **apa** yang ditemukan? Tidak ada subject.

      - **Perbaikan:** {S: Penicillin} {V: was discovered} {K: in 1928} {K: by Alexander Fleming}.
      - **Arti:** Penisilin ditemukan pada tahun 1928 oleh Alexander Fleming.
      - **Kosakata:** *discover* = menemukan · *was discovered* = ditemukan (pasif)
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a10
    tier: A
    type: choice
    objective: not-verb
    prompt: 'Diagnosis kalimat ini: *The letter written by the committee.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The letter} {K: written by the committee}.

      *written* (V3) tanpa *is/was/has* hanya keterangan: "surat **yang ditulis** oleh panitia". Surat itu kenapa? Belum ada verb utama.

      - **Perbaikan:** {S: The letter} {K: written by the committee} {V: arrived} {K: yesterday}.
      - **Arti:** Surat yang ditulis oleh panitia itu tiba kemarin.
      - **Kosakata:** *letter* = surat · *written* (V3 dari *write*) = ditulis · *committee* = panitia · *arrive* = tiba
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a11
    tier: A
    type: choice
    objective: core
    prompt: 'Diagnosis kalimat ini: *What she said at the meeting surprised everyone.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: D
    explanation: |
      **Bedah kalimat** (dua lapis):

      - Clause kecil: {C: What} {S: she} {V: said} {K: at the meeting} → "apa yang dia katakan di rapat"
      - Clause utama: {S: What she said at the meeting} {V: surprised} {O: everyone}

      Seluruh *What she said at the meeting* adalah **noun clause** yang menjadi subject. Total 2 verb (*said*, *surprised*) dan 1 connector (*what*), jadi pas.

      - **Arti:** Apa yang dia katakan di rapat mengejutkan semua orang.
      - **Kosakata:** *said* (V2 dari *say*) = berkata · *meeting* = rapat · *surprise* = mengejutkan · *everyone* = semua orang
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a12
    tier: A
    type: choice
    objective: connector
    prompt: 'Diagnosis kalimat ini: *The river floods every spring, farmers move their animals to higher ground.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The river} {V: floods} {K: every spring}, {S: farmers} {V: move} {O: their animals} {K: to higher ground}.

      2 verb (*floods*, *move*) tapi 0 connector. **Koma bukan connector.**

      - **Perbaikan:** {C: Because} {S: the river} {V: floods} {K: every spring}, {S: farmers} {V: move} {O: their animals} {K: to higher ground}.
      - **Arti:** Karena sungai banjir setiap musim semi, para petani memindahkan hewan mereka ke tempat yang lebih tinggi.
      - **Kosakata:** *flood* = banjir, membanjiri · *spring* = musim semi · *farmer* = petani · *higher ground* = dataran lebih tinggi
    source: https://www.ets.org/toefl/itp/test-content.html

  - id: a13
    tier: A
    type: choice
    objective: not-subject
    prompt: 'Diagnosis kalimat ini: *Is important to review your answers before submitting the test.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: A
    explanation: |
      **Bedah kalimat:** {V: Is} {O: important} {K: to review your answers before submitting the test}.

      Verb *is* ada, tapi **apa** yang penting? Dalam bahasa Indonesia "Penting untuk..." boleh tanpa subject, sedangkan bahasa Inggris wajib punya subject. Untuk kalimat seperti ini dipakai subject pengisi *It*.

      - **Perbaikan:** {S: It} {V: is} {O: important} {K: to review your answers before submitting the test}.
      - **Arti:** Penting untuk memeriksa kembali jawabanmu sebelum mengumpulkan tes.
      - **Kosakata:** *important* = penting · *review* = memeriksa kembali · *submit* = mengumpulkan, menyerahkan
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a14
    tier: A
    type: choice
    objective: core
    prompt: 'Diagnosis kalimat ini: *Many tourists from Europe and Australia to Bali every year.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: B
    explanation: |
      **Bedah kalimat:** {S: Many tourists} {K: from Europe and Australia} {K: to Bali} {K: every year}.

      Subject ada (*many tourists*), tapi mereka **ngapain** ke Bali? Tidak ada verb.

      - **Perbaikan:** {S: Many tourists} {K: from Europe and Australia} {V: travel} {K: to Bali every year}.
      - **Arti:** Banyak wisatawan dari Eropa dan Australia bepergian ke Bali setiap tahun.
      - **Kosakata:** *tourist* = wisatawan · *travel* = bepergian · *every year* = setiap tahun
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a15
    tier: A
    type: choice
    objective: connector
    prompt: 'Diagnosis kalimat ini: *The professor explained the theory, the students took notes.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The professor} {V: explained} {O: the theory}, {S: the students} {V: took} {O: notes}.

      2 verb (*explained*, *took*), 0 connector. Koma saja tidak cukup untuk menyambung dua clause.

      - **Perbaikan:** {S: The professor} {V: explained} {O: the theory}, {C: and} {S: the students} {V: took} {O: notes}.
      - **Arti:** Profesor itu menjelaskan teorinya, dan para mahasiswa mencatat.
      - **Kosakata:** *explain* = menjelaskan · *theory* = teori · *take notes* = mencatat
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a16
    tier: A
    type: choice
    objective: connector
    prompt: 'Diagnosis kalimat ini: *The book that I borrowed from the library is very interesting.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The book} [{C: that} {S: I} {V: borrowed} {K: from the library}] {V: is} {O: very interesting}.

      2 verb (*borrowed*, *is*) dan 1 connector (*that*), jadi pas. Clause *that I borrowed...* hanya menerangkan *the book*.

      - **Arti:** Buku yang aku pinjam dari perpustakaan itu sangat menarik.
      - **Kosakata:** *borrow* = meminjam · *library* = perpustakaan · *interesting* = menarik
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a17
    tier: A
    type: choice
    objective: not-subject
    prompt: 'Diagnosis kalimat ini: *During the meeting discussed the new schedule.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: A
    explanation: |
      **Bedah kalimat:** {K: During the meeting} {V: discussed} {O: the new schedule}.

      *During the meeting* diawali preposition *during*, jadi itu keterangan waktu. **Siapa** yang membahas? Tidak ada subject.

      - **Perbaikan:** {K: During the meeting}, {S: the managers} {V: discussed} {O: the new schedule}.
      - **Arti:** Selama rapat, para manajer membahas jadwal baru.
      - **Kosakata:** *during* = selama · *discuss* = membahas · *schedule* = jadwal
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a18
    tier: A
    type: choice
    objective: connector
    prompt: 'Diagnosis kalimat ini: *The students who live near the campus.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The students} [{C: who} {V: live} {K: near the campus}].

      *live* milik clause *who live near the campus* ("yang tinggal dekat kampus"). Ingat rumusnya: 1 connector butuh 2 verb. Di sini baru ada 1 verb, jadi clause utamanya belum punya verb.

      - **Perbaikan:** {S: The students} [{C: who} {V: live} {K: near the campus}] {V: walk} {K: to class}.
      - **Arti:** Para mahasiswa yang tinggal dekat kampus berjalan kaki ke kelas.
      - **Kosakata:** *near* = dekat · *campus* = kampus · *walk* = berjalan kaki
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a19
    tier: A
    type: choice
    objective: connector
    prompt: 'Diagnosis kalimat ini: *The new students arrived attended the orientation.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The new students} {V: arrived} {V: attended} {O: the orientation}.

      Dua verb berurutan (*arrived*, *attended*) tanpa connector. *arrived* juga tidak bisa dibaca sebagai V3 keterangan, karena *arrive* tidak punya bentuk pasif.

      - **Perbaikan:** {S: The new students} {V: arrived} {C: and} {V: attended} {O: the orientation}.
      - **Arti:** Para mahasiswa baru datang dan mengikuti orientasi.
      - **Kosakata:** *arrive* = tiba, datang · *attend* = menghadiri, mengikuti · *orientation* = orientasi
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a20
    tier: A
    type: choice
    objective: core
    prompt: 'Diagnosis kalimat ini: *To learn a new language takes time and patience.*'
    choices: ['Kurang subject', 'Kurang verb', 'Kelebihan subject/verb tanpa connector', 'Sudah benar']
    answer: D
    explanation: |
      **Bedah kalimat:** {S: To learn a new language} {V: takes} {O: time and patience}.

      Subject-nya **to-infinitive** (*To learn a new language* = "mempelajari bahasa baru"), dan verb-nya *takes*. Lengkap.

      - **Arti:** Mempelajari bahasa baru membutuhkan waktu dan kesabaran.
      - **Kosakata:** *language* = bahasa · *take* (time) = membutuhkan (waktu) · *patience* = kesabaran
    source: https://www.ets.org/toefl/itp/test-content.html

  # ---------------------------------------------------------------- Tier B: format BEPT
  - id: b01
    tier: B
    type: choice
    objective: core
    prompt: The first commercial radio station in the United States ____ broadcasting in 1920.
    choices: ['began', 'beginning', 'to begin', 'it began']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The first commercial radio station} {K: in the United States} {V: began} {O: broadcasting} {K: in 1920}.

      Subject sudah ada, yang kurang **verb**.

      - *beginning* (V-ing) dan *to begin* (to V) bukan verb utama.
      - *it began* memberi verb, tapi juga menambah subject kedua (*it*).

      - **Arti:** Stasiun radio komersial pertama di Amerika Serikat mulai bersiaran pada tahun 1920.
      - **Kosakata:** *commercial* = komersial · *station* = stasiun · *began* (V2 dari *begin*) = mulai · *broadcast* = menyiarkan
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b02
    tier: B
    type: choice
    objective: core
    prompt: ____ helps plants make food from sunlight.
    choices: ['Because chlorophyll', 'That chlorophyll', 'Chlorophyll it', 'Chlorophyll']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: Chlorophyll} {V: helps} {O: plants make food} {K: from sunlight}.

      Verb *helps* sudah ada, yang kurang **subject**.

      - *Because chlorophyll* / *That chlorophyll* menambah connector, padahal verb-nya cuma satu. 1 verb + 1 connector = kurang clause.
      - *Chlorophyll it* adalah double subject.

      - **Arti:** Klorofil membantu tumbuhan membuat makanan dari sinar matahari.
      - **Kosakata:** *chlorophyll* = klorofil, zat hijau daun · *plant* = tumbuhan · *sunlight* = sinar matahari
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b03
    tier: B
    type: choice
    objective: connector
    prompt: Many students ____ to study abroad apply for scholarships early.
    choices: ['want', 'are wanting', 'they want', 'who want']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: Many students} {C: who} {V: want} {O: to study abroad} {V: apply} {K: for scholarships early}.

      Verb utama *apply* sudah ada. Isian juga punya verb (*want*), jadi totalnya 2 verb dan **harus ada 1 connector**. Hanya *who want* yang membawa connector.

      - *want* / *are wanting* → 2 verb, 0 connector.
      - *they want* → 2 verb, 0 connector, plus subject ganda.

      - **Arti:** Banyak mahasiswa yang ingin kuliah di luar negeri mendaftar beasiswa lebih awal.
      - **Kosakata:** *abroad* = di luar negeri · *apply for* = mendaftar · *scholarship* = beasiswa · *early* = lebih awal
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b04
    tier: B
    type: choice
    objective: v2-v3
    prompt: The bridge ____ in 1890 still carries traffic today.
    choices: ['built', 'was built', 'it was built', 'which built']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The bridge} {K: built in 1890} {K: still} {V: carries} {O: traffic} {K: today}.

      Verb utama *carries* sudah ada, jadi isian **tidak boleh** menambah verb baru tanpa connector. *built* (V3) di sini adalah keterangan: "jembatan **yang dibangun** tahun 1890".

      - *was built* → 2 verb tanpa connector.
      - *which built* → ada connector, tapi bentuknya aktif ("yang membangun"). Jembatan tidak membangun apa-apa.

      - **Arti:** Jembatan yang dibangun pada tahun 1890 itu masih dilalui kendaraan hingga hari ini.
      - **Kosakata:** *bridge* = jembatan · *built* (V3 dari *build*) = dibangun · *carry* = membawa, menampung · *traffic* = lalu lintas
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b05
    tier: B
    type: choice
    objective: connector
    prompt: When the temperature drops below 0°C, ____.
    choices: ['freezing the water', 'the freezing of water', 'water to freeze', 'water freezes']
    answer: D
    explanation: |
      **Kalimat lengkap:** {C: When} {S: the temperature} {V: drops} {K: below 0°C}, {S: water} {V: freezes}.

      *When* adalah connector, jadi harus ada **2 clause**. Clause kedua butuh subject + verb, dan hanya *water freezes* yang punya keduanya.

      - *freezing the water*, *the freezing of water*, *water to freeze* → tidak ada verb utama.

      - **Arti:** Ketika suhu turun di bawah 0°C, air membeku.
      - **Kosakata:** *temperature* = suhu · *drop* = turun · *below* = di bawah · *freeze* = membeku
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b06
    tier: B
    type: choice
    objective: not-verb
    prompt: Honeybees communicate the location of food ____ a series of movements called a dance.
    choices: ['by performing', 'they perform', 'are performed', 'perform']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Honeybees} {V: communicate} {O: the location of food} {K: by performing a series of movements called a dance}.

      Clause-nya sudah lengkap (*Honeybees communicate...*). Tidak ada connector, jadi isian **tidak boleh** berupa verb baru. *by performing* = "dengan melakukan" adalah keterangan cara.

      - *they perform*, *perform*, *are performed* → menambah verb tanpa connector.

      - **Arti:** Lebah madu memberi tahu letak makanan dengan melakukan serangkaian gerakan yang disebut tarian.
      - **Kosakata:** *honeybee* = lebah madu · *communicate* = menyampaikan · *location* = lokasi · *perform* = melakukan · *a series of* = serangkaian
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b07
    tier: B
    type: choice
    objective: connector
    prompt: Although the experiment failed, ____ valuable data for future research.
    choices: ['providing', 'the results provided', 'to provide', 'provided by the results']
    answer: B
    explanation: |
      **Kalimat lengkap:** {C: Although} {S: the experiment} {V: failed}, {S: the results} {V: provided} {O: valuable data} {K: for future research}.

      *Although* (connector) + clause pertama sudah ada. Clause kedua (clause utama) masih butuh **subject + verb**: *the results provided*.

      - *providing*, *to provide* → bukan verb utama dan tidak ada subject.
      - *provided by the results* → V3 keterangan, tidak ada subject.

      - **Arti:** Meskipun eksperimen itu gagal, hasilnya memberikan data berharga untuk penelitian di masa depan.
      - **Kosakata:** *although* = meskipun · *fail* = gagal · *provide* = memberikan · *valuable* = berharga · *research* = penelitian
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b08
    tier: B
    type: choice
    objective: core
    prompt: The city of Malang ____ for its cool climate and its many universities.
    choices: ['known', 'knowing', 'is known', 'it is known']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The city} {K: of Malang} {V: is known} {K: for its cool climate and its many universities}.

      Belum ada verb utama. *known* (V3) butuh *be* di depannya supaya jadi verb pasif: *is known* = "dikenal".

      - *known* saja → V3 tanpa auxiliary, bukan verb.
      - *knowing* → V-ing tanpa auxiliary, bukan verb.
      - *it is known* → double subject (*The city* + *it*).

      - **Arti:** Kota Malang dikenal karena iklimnya yang sejuk dan banyaknya universitas.
      - **Kosakata:** *be known for* = dikenal karena · *cool* = sejuk · *climate* = iklim
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b09
    tier: B
    type: choice
    style: error
    objective: not-subject
    prompt: 'The [[migration]] of birds [[it]] [[depends]] partly on [[changes]] in daylight.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The migration} {K: of birds} {X: it} {V: depends} {K: partly on changes in daylight}.

      Verb-nya *depends* (bergantung). Siapa yang bergantung? *The migration of birds*. Itu sudah subject. *it* menjadi **subject kedua** untuk verb yang sama, jadi harus dihapus.

      - **Perbaikan:** {S: The migration of birds} {V: depends} {K: partly on changes in daylight}.
      - **Arti:** Migrasi burung sebagian bergantung pada perubahan lamanya cahaya siang.
      - **Kosakata:** *migration* = migrasi, perpindahan · *depend on* = bergantung pada · *partly* = sebagian · *change* = perubahan · *daylight* = cahaya siang hari
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b10
    tier: B
    type: choice
    style: error
    objective: not-subject
    prompt: '[[In]] the [[early]] morning [[is]] the best time [[to observe]] birds.'
    answer: A
    explanation: |
      **Bedah kalimat:** {X: In} {K: the early morning} {V: is} {O: the best time to observe birds}.

      Verb-nya *is*. Subject-nya harus noun, tapi yang ada di depan *is* adalah *In the early morning*, yaitu keterangan waktu yang diawali preposition. **Prepositional phrase tidak bisa jadi subject.** Buang *In*, maka *the early morning* menjadi subject.

      - **Perbaikan:** {S: The early morning} {V: is} {O: the best time to observe birds}.
      - **Arti:** Pagi-pagi sekali adalah waktu terbaik untuk mengamati burung.
      - **Kosakata:** *early morning* = pagi-pagi · *the best time* = waktu terbaik · *observe* = mengamati
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b11
    tier: B
    type: choice
    style: error
    objective: not-verb
    prompt: 'The [[reports]] [[prepared]] by the committee [[containing]] [[several]] errors.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The reports} {K: prepared by the committee} {X: containing} {O: several errors}.

      *prepared by the committee* = "yang disiapkan oleh panitia", hanya keterangan (V3). Lalu *containing* (V-ing) juga bukan verb utama. Akibatnya kalimat **tidak punya verb**.

      - **Perbaikan:** {S: The reports} {K: prepared by the committee} {V: contained} {O: several errors}.
      - **Arti:** Laporan-laporan yang disiapkan oleh panitia itu memuat beberapa kesalahan.
      - **Kosakata:** *report* = laporan · *prepare* = menyiapkan · *contain* = memuat, berisi · *several* = beberapa · *error* = kesalahan
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b12
    tier: B
    type: choice
    style: error
    objective: not-verb
    prompt: 'When magma [[rises]] through cracks in the crust, [[new]] volcanoes [[can]] [[forming]].'
    answer: D
    explanation: |
      **Bedah kalimat:** {C: When} {S: magma} {V: rises} {K: through cracks in the crust}, {S: new volcanoes} {V: can} {X: forming}.

      Setelah **modal** (*can, will, must, may, should*) wajib **V1** (bentuk dasar). *can forming* salah, yang benar *can form*.

      - **Perbaikan:** … {S: new volcanoes} {V: can form}.
      - **Arti:** Ketika magma naik melalui retakan di kerak bumi, gunung api baru dapat terbentuk.
      - **Kosakata:** *rise* = naik · *crack* = retakan · *crust* = kerak (bumi) · *volcano* = gunung api · *form* = terbentuk
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b13
    tier: B
    type: choice
    style: error
    objective: not-subject
    prompt: 'The [[library]] [[which]] opened last year [[it]] has [[more than]] 50,000 books.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The library} [{C: which} {V: opened} {K: last year}] {X: it} {V: has} {O: more than 50,000 books}.

      *which opened last year* = "yang dibuka tahun lalu", menerangkan *The library*. Subject clause utamanya tetap *The library*, jadi *it* adalah **double subject**.

      - **Perbaikan:** {S: The library which opened last year} {V: has} {O: more than 50,000 books}.
      - **Arti:** Perpustakaan yang dibuka tahun lalu itu memiliki lebih dari 50.000 buku.
      - **Kosakata:** *library* = perpustakaan · *open* = dibuka, membuka · *more than* = lebih dari
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b14
    tier: B
    type: choice
    style: error
    objective: not-subject
    prompt: 'Penicillin, [[discovered]] by Alexander Fleming in 1928, [[it]] [[changed]] the [[treatment]] of infections.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: Penicillin}, {K: discovered by Alexander Fleming in 1928}, {X: it} {V: changed} {O: the treatment of infections}.

      Bagian di antara dua koma hanya keterangan ("yang ditemukan oleh Fleming pada 1928"). Subject-nya *Penicillin*, jadi *it* adalah double subject.

      - **Perbaikan:** {S: Penicillin}, {K: discovered by Alexander Fleming in 1928}, {V: changed} {O: the treatment of infections}.
      - **Arti:** Penisilin, yang ditemukan oleh Alexander Fleming pada 1928, mengubah cara pengobatan infeksi.
      - **Kosakata:** *discover* = menemukan · *treatment* = pengobatan · *infection* = infeksi
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html

  - id: b15
    tier: B
    type: choice
    objective: v2-v3
    prompt: ____ in the Pacific Ocean, the Mariana Trench is the deepest known point on Earth.
    choices: ['It is located', 'Located', 'Is located', 'Which located']
    answer: B
    explanation: |
      **Kalimat lengkap:** {K: Located in the Pacific Ocean}, {S: the Mariana Trench} {V: is} {O: the deepest known point on Earth}.

      Clause utama sudah lengkap (*the Mariana Trench is...*). Bagian sebelum koma harus keterangan **tanpa verb baru**: *Located* = "yang terletak".

      - *It is located* / *Is located* → verb baru tanpa connector.
      - *Which located* → *which* tidak bisa membuka kalimat seperti ini, dan bentuknya aktif.

      - **Arti:** Terletak di Samudra Pasifik, Palung Mariana adalah titik terdalam yang diketahui di Bumi.
      - **Kosakata:** *located* = terletak · *trench* = palung · *deepest* = paling dalam · *known* = diketahui
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b16
    tier: B
    type: choice
    objective: connector
    prompt: The students ____ the highest scores will receive scholarships.
    choices: ['get', 'are getting', 'they get', 'who get']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The students} [{C: who} {V: get} {O: the highest scores}] {V: will receive} {O: scholarships}.

      Verb utama *will receive* sudah ada. Isian punya verb (*get*), jadi butuh connector: *who get*.

      - *get* / *are getting* → 2 verb tanpa connector.
      - *they get* → double subject.

      - **Arti:** Mahasiswa yang mendapat nilai tertinggi akan menerima beasiswa.
      - **Kosakata:** *highest* = tertinggi · *score* = nilai · *receive* = menerima · *scholarship* = beasiswa
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b17
    tier: B
    type: choice
    objective: core
    prompt: Since the price of rice increased, many families ____ less.
    choices: ['buying', 'to buy', 'have bought', 'bought it']
    answer: C
    explanation: |
      **Kalimat lengkap:** {C: Since} {S: the price} {K: of rice} {V: increased}, {S: many families} {V: have bought} {K: less}.

      *Since* (karena/sejak) adalah connector, jadi clause kedua butuh verb utama: *have bought*.

      - *buying* / *to buy* → bukan verb utama.
      - *bought it* → ada verb, tapi *it* tidak jelas merujuk ke apa, dan *less* setelah object jadi janggal.

      - **Arti:** Sejak harga beras naik, banyak keluarga membeli lebih sedikit.
      - **Kosakata:** *since* = sejak, karena · *price* = harga · *rice* = beras · *increase* = naik · *less* = lebih sedikit
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b18
    tier: B
    type: choice
    objective: core
    prompt: ____ the most important invention of the twentieth century is still debated.
    choices: ['What was', 'That was', 'Was', 'It was']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: {C: What} {V: was} the most important invention of the twentieth century} {V: is still debated}.

      Verb utama *is debated* butuh subject. *What was the most important invention...* adalah **noun clause** ("apa penemuan terpenting...") yang bisa jadi subject: 2 verb (*was*, *is debated*) + 1 connector (*what*).

      - *That was* → *that* di sini tidak membentuk subject yang bermakna.
      - *Was* / *It was* → 2 verb tanpa connector.

      - **Arti:** Apa penemuan terpenting abad ke-20 masih diperdebatkan.
      - **Kosakata:** *invention* = penemuan · *twentieth century* = abad ke-20 · *debate* = memperdebatkan
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b19
    tier: B
    type: choice
    objective: not-verb
    prompt: Volcanic eruptions can change the climate ____ large amounts of ash into the atmosphere.
    choices: ['they send', 'sent', 'send', 'by sending']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: Volcanic eruptions} {V: can change} {O: the climate} {K: by sending large amounts of ash into the atmosphere}.

      Clause sudah lengkap dan tidak ada connector, jadi isian tidak boleh berupa verb baru. *by sending* = "dengan mengirimkan" (keterangan cara).

      - *they send* / *send* / *sent* → verb tambahan tanpa connector.

      - **Arti:** Letusan gunung api dapat mengubah iklim dengan melontarkan abu dalam jumlah besar ke atmosfer.
      - **Kosakata:** *volcanic eruption* = letusan gunung api · *climate* = iklim · *large amounts of* = sejumlah besar · *ash* = abu
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b20
    tier: B
    type: choice
    objective: v2-v3
    prompt: Borobudur Temple, ____ in the ninth century, is the largest Buddhist temple in the world.
    choices: ['which built', 'it was built', 'built', 'was built']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: Borobudur Temple}, {K: built in the ninth century}, {V: is} {O: the largest Buddhist temple in the world}.

      Verb utama *is* sudah ada. Bagian di antara koma harus keterangan pasif: *built* = "yang dibangun".

      - *which built* → aktif ("yang membangun"); candi tidak membangun.
      - *it was built* / *was built* → verb baru tanpa connector.

      - **Arti:** Candi Borobudur, yang dibangun pada abad ke-9, adalah candi Buddha terbesar di dunia.
      - **Kosakata:** *temple* = candi, kuil · *built* = dibangun · *century* = abad · *largest* = terbesar
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b21
    tier: B
    type: choice
    style: error
    objective: not-verb
    prompt: 'The [[farmers]] in this region [[growing]] rice, corn, and [[various]] [[kinds]] of vegetables.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The farmers} {K: in this region} {X: growing} {O: rice, corn, and various kinds of vegetables}.

      *growing* (V-ing) tanpa *are* bukan verb utama, jadi kalimat ini tidak punya verb.

      - **Perbaikan:** {S: The farmers} {K: in this region} {V: grow} {O: rice, corn, and various kinds of vegetables}.
      - **Arti:** Para petani di daerah ini menanam padi, jagung, dan berbagai jenis sayuran.
      - **Kosakata:** *region* = daerah · *grow* = menanam · *corn* = jagung · *various* = berbagai · *vegetable* = sayuran
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b22
    tier: B
    type: choice
    style: error
    objective: connector
    prompt: '[[Because]] the heavy rain, the [[football]] match [[was]] [[postponed]].'
    answer: A
    explanation: |
      **Bedah kalimat:** {X: Because} {K: the heavy rain}, {S: the football match} {V: was postponed}.

      *Because* adalah connector, jadi harus diikuti **S + V**. Tapi *the heavy rain* hanya noun phrase tanpa verb. Untuk noun, pakai preposition *because of*.

      | Kata | Jenis | Diikuti |
      |---|---|---|
      | because | connector | S + V |
      | because of | preposition | noun |

      - **Perbaikan:** {K: Because of the heavy rain}, {S: the football match} {V: was postponed}.
      - **Arti:** Karena hujan deras, pertandingan sepak bola ditunda.
      - **Kosakata:** *heavy rain* = hujan deras · *match* = pertandingan · *postpone* = menunda
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b23
    tier: B
    type: choice
    style: error
    objective: not-subject
    prompt: 'The scientists [[who]] [[studied]] the virus [[they]] [[published]] their findings.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The scientists} [{C: who} {V: studied} {O: the virus}] {X: they} {V: published} {O: their findings}.

      Subject clause utama sudah *The scientists* (yang diterangkan oleh *who studied the virus*). *they* adalah double subject.

      - **Perbaikan:** {S: The scientists who studied the virus} {V: published} {O: their findings}.
      - **Arti:** Para ilmuwan yang meneliti virus itu menerbitkan temuan mereka.
      - **Kosakata:** *scientist* = ilmuwan · *study* = meneliti · *publish* = menerbitkan · *findings* = temuan
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b24
    tier: B
    type: choice
    style: error
    objective: not-verb
    prompt: 'The Internet [[has]] [[changing]] the way people [[communicate]] with [[each other]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The Internet} {V: has} {X: changing} {O: the way people communicate with each other}.

      Setelah *have/has*, wajib **V3**: *has changed*. *has changing* tidak pernah benar.

      - **Perbaikan:** {S: The Internet} {V: has changed} {O: the way people communicate with each other}.
      - **Arti:** Internet telah mengubah cara orang berkomunikasi satu sama lain.
      - **Kosakata:** *change* = mengubah · *the way* = cara · *communicate* = berkomunikasi · *each other* = satu sama lain
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: b25
    tier: B
    type: choice
    style: error
    objective: not-verb
    prompt: '[[Before]] the exam [[begins]], all students [[must]] [[turning]] off their phones.'
    answer: D
    explanation: |
      **Bedah kalimat:** {C: Before} {S: the exam} {V: begins}, {S: all students} {V: must} {X: turning off} {O: their phones}.

      Setelah modal (*must, can, will, should*), wajib **V1**: *must turn off*.

      - **Perbaikan:** … {S: all students} {V: must turn off} {O: their phones}.
      - **Arti:** Sebelum ujian dimulai, semua siswa harus mematikan ponsel mereka.
      - **Kosakata:** *begin* = dimulai · *must* = harus · *turn off* = mematikan
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html

  # ---------------------------------------------------------------- Tier C: kalimat panjang & jebakan
  - id: c01
    tier: C
    type: choice
    objective: v2-v3
    prompt: The ancient city of Pompeii, ____ by the eruption of Mount Vesuvius in AD 79, was rediscovered in the eighteenth century.
    choices: ['which buried', 'was buried', 'buried', 'it was buried']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The ancient city of Pompeii}, {K: buried by the eruption of Mount Vesuvius in AD 79}, {V: was rediscovered} {K: in the eighteenth century}.

      Verb utama *was rediscovered* sudah ada di akhir. Isian di antara koma harus **keterangan pasif**: *buried* = "yang terkubur" (= *which was buried*).

      - *which buried* → aktif ("yang mengubur"); kotanya dikubur, bukan mengubur.
      - *was buried* → 2 verb tanpa connector.
      - *it was buried* → double subject dan 2 verb.

      - **Arti:** Kota kuno Pompeii, yang terkubur oleh letusan Gunung Vesuvius pada tahun 79 M, ditemukan kembali pada abad ke-18.
      - **Kosakata:** *ancient* = kuno · *bury* = mengubur · *eruption* = letusan · *rediscover* = menemukan kembali · *century* = abad
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: c02
    tier: C
    type: choice
    style: error
    objective: v2-v3
    prompt: 'Scientists [[believe]] that the dinosaurs [[disappeared]] about 66 million years ago [[were]] killed [[by]] an asteroid impact.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: Scientists} {V: believe} {C: that} {S: the dinosaurs} {X: disappeared} {K: about 66 million years ago} {V: were killed} {K: by an asteroid impact}.

      Hitung: verb = *believe*, *disappeared*, *were killed* = **3**; connector = *that* = **1**. Seharusnya 3 verb butuh 2 connector.

      *disappeared* juga tidak bisa dibaca sebagai V3 keterangan, karena *disappear* (menghilang) tidak punya bentuk pasif. Jadi butuh connector tambahan.

      - **Perbaikan:** … {C: that} {S: the dinosaurs} {C: that} {V: disappeared} {K: about 66 million years ago} {V: were killed} {K: by an asteroid impact}.
      - **Arti:** Para ilmuwan percaya bahwa dinosaurus yang punah sekitar 66 juta tahun lalu terbunuh oleh tumbukan asteroid.
      - **Kosakata:** *believe* = percaya · *disappear* = menghilang, punah · *million* = juta · *impact* = tumbukan
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: c03
    tier: C
    type: choice
    objective: core
    prompt: ____ is still a mystery to scientists.
    choices: ['Some animals migrate thousands of kilometers', 'Because some animals migrate thousands of kilometers', 'Some animals migrating thousands of kilometers', 'Why some animals migrate thousands of kilometers']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: {C: Why} some animals migrate thousands of kilometers} {V: is} {O: still a mystery} {K: to scientists}.

      Isian harus menjadi **subject** untuk *is*. Noun clause (*Why + S + V*) bisa jadi subject: 2 verb (*migrate*, *is*) + 1 connector (*why*) = pas.

      - A → 2 verb, 0 connector.
      - *Because...* → clause *because* tidak bisa jadi subject.
      - *Some animals migrating...* → *is* menjadi verb tunggal untuk "animals" jamak, dan maknanya tidak jelas.

      - **Arti:** Mengapa sebagian hewan bermigrasi ribuan kilometer masih menjadi misteri bagi para ilmuwan.
      - **Kosakata:** *migrate* = bermigrasi · *thousands of* = ribuan · *mystery* = misteri
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: c04
    tier: C
    type: choice
    style: error
    objective: not-verb
    prompt: 'The Great Barrier Reef, [[which]] [[stretches]] more than 2,000 kilometers along [[the coast]] of Australia, [[being]] home to thousands of species.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The Great Barrier Reef}, [{C: which} {V: stretches} {K: more than 2,000 kilometers along the coast of Australia}], {X: being} {O: home to thousands of species}.

      Clause *which...* di antara koma hanya menerangkan. Subject *The Great Barrier Reef* masih butuh **verb utama**, sedangkan *being* (V-ing) bukan verb.

      - **Perbaikan:** … {V: is} {O: home to thousands of species}.
      - **Arti:** Great Barrier Reef, yang membentang lebih dari 2.000 kilometer di sepanjang pantai Australia, menjadi rumah bagi ribuan spesies.
      - **Kosakata:** *reef* = terumbu karang · *stretch* = membentang · *coast* = pantai · *be home to* = menjadi rumah bagi · *species* = spesies
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: c05
    tier: C
    type: choice
    objective: connector
    prompt: The more than 17,000 islands of Indonesia ____ a wide variety of ecosystems, from rainforests to coral reefs.
    choices: ['contain', 'containing', 'they contain', 'which contain']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The more than 17,000 islands} {K: of Indonesia} {V: contain} {O: a wide variety of ecosystems}, {K: from rainforests to coral reefs}.

      Belum ada verb utama sama sekali.

      - *containing* → V-ing, bukan verb.
      - *they contain* → double subject.
      - *which contain* → menambah connector, jadi *which contain* hanya menerangkan pulau-pulau dan kalimat utamanya tetap tanpa verb.

      - **Arti:** Lebih dari 17.000 pulau di Indonesia memiliki beragam ekosistem, dari hutan hujan hingga terumbu karang.
      - **Kosakata:** *island* = pulau · *contain* = memuat, memiliki · *a wide variety of* = beragam · *rainforest* = hutan hujan · *coral reef* = terumbu karang
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: c06
    tier: C
    type: choice
    style: error
    objective: connector
    prompt: '[[Although]] the team [[worked]] through the night, [[but]] they [[could not]] finish the report.'
    answer: C
    explanation: |
      **Bedah kalimat:** {C: Although} {S: the team} {V: worked} {K: through the night}, {X: but} {S: they} {V: could not finish} {O: the report}.

      2 verb (*worked*, *could not finish*) cukup **1 connector**. Di sini ada 2 (*although* + *but*), jadi kelebihan. Dalam bahasa Indonesia "meskipun..., tetapi..." terasa wajar, tapi dalam bahasa Inggris pasangan ini salah.

      - **Perbaikan:** {C: Although} {S: the team} {V: worked} {K: through the night}, {S: they} {V: could not finish} {O: the report}.
      - **Arti:** Meskipun tim itu bekerja semalaman, mereka tidak bisa menyelesaikan laporannya.
      - **Kosakata:** *although* = meskipun · *through the night* = semalaman · *could not* = tidak bisa (lampau) · *finish* = menyelesaikan
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: c07
    tier: C
    type: choice
    objective: v2-v3
    prompt: Coffee, ____ in Ethiopia, became popular in Yemen in the fifteenth century.
    choices: ['believed to have originated', 'it is believed to have originated', 'is believed to have originated', 'which believed to have originated']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Coffee}, {K: believed to have originated in Ethiopia}, {V: became} {O: popular} {K: in Yemen in the fifteenth century}.

      Verb utama *became* sudah ada. Isian di antara koma harus **keterangan tanpa verb baru**: *believed to have originated* (= *which is believed to have originated*).

      - *it is believed...* → double subject dan verb tambahan.
      - *is believed...* → 2 verb tanpa connector.
      - *which believed...* → aktif ("yang memercayai"); kopi tidak memercayai apa-apa.

      - **Arti:** Kopi, yang diyakini berasal dari Etiopia, menjadi populer di Yaman pada abad ke-15.
      - **Kosakata:** *believed* = diyakini · *originate* = berasal · *became* (V2 dari *become*) = menjadi · *century* = abad
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: c08
    tier: C
    type: choice
    objective: connector
    prompt: The Komodo dragon, ____ only on a few islands in eastern Indonesia, is the largest living lizard in the world.
    choices: ['is found', 'it is found', 'finding', 'which is found']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The Komodo dragon}, [{C: which} {V: is found} {K: only on a few islands in eastern Indonesia}], {V: is} {O: the largest living lizard in the world}.

      Verb utama *is* sudah ada. Isian punya verb (*is found*), jadi butuh connector: *which is found* (2 verb, 1 connector).

      - *is found* → 2 verb tanpa connector.
      - *it is found* → double subject.
      - *finding* → aktif ("menemukan"); komodo tidak menemukan apa-apa.

      - **Arti:** Komodo, yang hanya ditemukan di beberapa pulau di Indonesia bagian timur, adalah kadal hidup terbesar di dunia.
      - **Kosakata:** *be found* = ditemukan, terdapat · *island* = pulau · *eastern* = bagian timur · *living* = yang masih hidup · *lizard* = kadal
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: c09
    tier: C
    type: choice
    style: error
    objective: not-verb
    prompt: '[[When]] the first settlers [[arrived]] in the valley, [[finding]] fertile land [[and]] plenty of water.'
    answer: C
    explanation: |
      **Bedah kalimat:** {C: When} {S: the first settlers} {V: arrived} {K: in the valley}, {X: finding} {O: fertile land and plenty of water}.

      *When* (connector) + clause pertama sudah ada, tapi clause kedua tidak punya subject maupun verb. *finding* (V-ing) bukan verb utama.

      - **Perbaikan:** {C: When} {S: the first settlers} {V: arrived} {K: in the valley}, {S: they} {V: found} {O: fertile land and plenty of water}.
      - **Arti:** Ketika para pemukim pertama tiba di lembah itu, mereka menemukan tanah subur dan banyak air.
      - **Kosakata:** *settler* = pemukim · *valley* = lembah · *fertile* = subur · *plenty of* = banyak
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: c10
    tier: C
    type: choice
    objective: core
    prompt: ____ that regular exercise improves memory has been confirmed by several studies.
    choices: ['The idea', 'It is the idea', 'The idea is', 'Because the idea']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The idea} [{C: that} {S: regular exercise} {V: improves} {O: memory}] {V: has been confirmed} {K: by several studies}.

      Hitung: verb = *improves*, *has been confirmed* = 2; connector = *that* = 1. Pas. Isian cukup memberi **subject**: *The idea*. Clause *that...* menjelaskan isi gagasan itu.

      - *It is the idea* / *The idea is* → verb tambahan, jadi 3 verb dengan 1 connector.
      - *Because the idea* → connector tambahan.

      - **Arti:** Gagasan bahwa olahraga teratur meningkatkan daya ingat telah dikonfirmasi oleh beberapa penelitian.
      - **Kosakata:** *idea* = gagasan · *regular* = teratur · *improve* = meningkatkan · *memory* = daya ingat · *confirm* = mengonfirmasi
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: c11
    tier: C
    type: choice
    style: error
    objective: not-verb
    prompt: 'Scientists have long [[wondered]] why some [[birds]] fly at night [[while]] others [[flying]] during the day.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: Scientists} {V: have long wondered} {C: why} {S: some birds} {V: fly} {K: at night} {C: while} {S: others} {X: flying} {K: during the day}.

      Ada 3 clause (connector *why* dan *while*), jadi butuh 3 verb. Clause ketiga (*others...*) memakai *flying*, padahal V-ing tanpa *are* bukan verb. Bentuknya harus sejajar dengan *fly*.

      - **Perbaikan:** … {C: while} {S: others} {V: fly} {K: during the day}.
      - **Arti:** Para ilmuwan sudah lama bertanya-tanya mengapa sebagian burung terbang pada malam hari sementara yang lain terbang pada siang hari.
      - **Kosakata:** *wonder* = bertanya-tanya · *at night* = pada malam hari · *while* = sementara · *others* = yang lain
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
  - id: c12
    tier: C
    type: choice
    objective: core
    prompt: The tallest mountain in Indonesia, Puncak Jaya ____ 4,884 meters above sea level.
    choices: ['rising', 'rises', 'which rises', 'it rises']
    answer: B
    explanation: |
      **Kalimat lengkap:** {K: The tallest mountain in Indonesia}, {S: Puncak Jaya} {V: rises} {K: 4,884 meters above sea level}.

      Bagian sebelum koma adalah **appositive** (sebutan lain untuk Puncak Jaya), bukan subject tambahan. Subject *Puncak Jaya* masih butuh verb: *rises*.

      - *rising* → bukan verb.
      - *which rises* → connector tambahan, jadi kalimat utama tetap tanpa verb.
      - *it rises* → double subject.

      - **Arti:** Gunung tertinggi di Indonesia, Puncak Jaya, menjulang 4.884 meter di atas permukaan laut.
      - **Kosakata:** *tallest* = tertinggi · *rise* = menjulang, naik · *above sea level* = di atas permukaan laut
    source: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
---

# Subject & Verb: Kerangka Kalimat

Banyak soal **Structure** di BEPT sebenarnya hanya menguji satu hal: *apakah kerangka kalimatnya
lengkap, tidak kurang dan tidak lebih?* Kuasai modul ini sebelum topik grammar lain, karena semua
topik berikutnya dibangun di atas cara berpikir ini.

## Cara membaca label warna

Di modul ini, kalimat-kalimat contoh "dibedah" dengan label warna. Tujuannya supaya kamu langsung
melihat mana subject dan mana verb:

| Label | Artinya | Contoh |
|---|---|---|
| {S: S} | **Subject**: pelaku, atau hal yang dibicarakan | {S: The students} study. |
| {V: V} | **Verb**: kata kerja utama, termasuk *is, has, can* di depannya | The students {V: study}. |
| {O: O} | **Object / pelengkap**: yang dikenai verb, atau yang melengkapinya | They read {O: books}. |
| {C: C} | **Connector**: kata penghubung antar-clause | I stayed {C: because} it rained. |
| {K: K} | **Keterangan**: tempat, waktu, cara, atau phrase tambahan. Boleh dicoret saat mencari S dan V | They study {K: in the library}. |
| {X: X} | **Salah / berlebih**: bagian yang membuat kalimat salah | {S: My brother} {X: he} works here. |

> [!TIP]
> Saat mengerjakan soal, lakukan hal yang sama di kepalamu: **coret dulu semua K**, lalu cari S dan V
> di bagian yang tersisa.

## Di BEPT muncul seperti ini

**Structure** (lengkapi kalimat):

> The first commercial radio station in the United States ____ broadcasting in 1920.
>
> (A) began · (B) beginning · (C) to begin · (D) it began

Bedah kalimatnya:

{S: The first commercial radio station} {K: in the United States} {V: ____} {O: broadcasting} {K: in 1920}.

Subject sudah ada, tapi **verb belum**. Isian harus berupa verb.

- *beginning* (V-ing) dan *to begin* (to V) **bukan verb**.
- *it began* memang punya verb, tapi menambah subject kedua (*it*).
- Jawabannya **(A) began**.

*Arti: Stasiun radio komersial pertama di Amerika Serikat mulai bersiaran pada tahun 1920.*

**Written Expression** (cari bagian yang salah):

> The *migration* (A) of birds *it* (B) *depends* (C) partly on *changes* (D) in daylight.

Bedah kalimatnya:

{S: The migration} {K: of birds} {X: it} {V: depends} {K: partly on changes in daylight}.

Verb-nya *depends* (bergantung). Siapa yang bergantung? *The migration of birds*, dan itu sudah
subject. *it* jadi subject kedua untuk verb yang sama. Yang salah: **(B)**.

*Arti: Migrasi burung sebagian bergantung pada perubahan lamanya cahaya siang.*

## Rumus inti

```text
1 clause  =  S + V
2 clause  =  S + V  + connector +  S + V
3 clause  =  S + V  + connector +  S + V  + connector +  S + V

        jumlah verb utama  =  jumlah connector + 1
```

| Situasi | Contoh | Arti | Status |
|---|---|---|---|
| 1 verb, 0 connector | {S: The bus} {V: left} {K: early}. | Bus itu berangkat lebih awal. | ✅ |
| 2 verb, 1 connector | {S: The bus} {V: left} {K: early} {C: because} {S: it} {V: was} {O: full}. | Bus berangkat lebih awal karena penuh. | ✅ |
| 2 verb, 0 connector | {S: The bus} {V: left} {K: early} {S: it} {V: was} {O: full}. | (dua kalimat ditempel tanpa penghubung) | ❌ kurang connector |
| 1 verb, 1 connector | {C: Because} {S: the bus} {V: left} {K: early}. | Karena bus berangkat lebih awal. (lalu?) | ❌ kurang clause |
| 2 verb, 2 connector | {C: Although} {S: it} {V: rained}, {X: but} {S: we} {V: went out}. | Meskipun hujan, tetapi kami keluar. | ❌ kelebihan connector |

**Connector** adalah kata yang menggabungkan clause:

| Jenis | Contoh | Arti |
|---|---|---|
| Coordinate (FANBOYS) | for, and, nor, but, or, yet, so | karena, dan, juga tidak, tetapi, atau, namun, jadi |
| Adverb clause | because, although, when, while, if, since, after, before, until | karena, meskipun, ketika, sementara, jika, sejak/karena, setelah, sebelum, sampai |
| Adjective clause | who, which, that, whom, whose, where | yang (orang), yang (benda), yang, yang (objek orang), yang ... -nya, tempat di mana |
| Noun clause | that, what, why, how, whether, if | bahwa, apa yang, mengapa, bagaimana, apakah, apakah |

> [!TIP]
> *who/which/that* di adjective clause sering sekaligus jadi **subject** clause-nya:
>
> {S: The man} [{C: who} {V: lives} {K: next door}] {V: is} {O: a doctor}.
>
> *who* adalah connector sekaligus subject untuk *lives*. Verb utama kalimatnya tetap *is*.
> *Arti: Pria yang tinggal di sebelah adalah seorang dokter.*

## Apa yang bisa jadi subject

| Bentuk | Contoh | Arti |
|---|---|---|
| Noun / noun phrase | {S: The new library} {V: opens} {K: at 8}. | Perpustakaan baru buka jam 8. |
| Pronoun | {S: She} {V: teaches} {O: physics}. | Dia mengajar fisika. |
| Gerund (V-ing) | {S: Reading every day} {V: improves} {O: vocabulary}. | Membaca setiap hari meningkatkan kosakata. |
| To-infinitive | {S: To pass the test} {V: requires} {O: practice}. | Untuk lulus tes, dibutuhkan latihan. |
| Noun clause | {S: What he said} {V: surprised} {O: everyone}. | Apa yang dia katakan mengejutkan semua orang. |

**Tidak pernah bisa jadi subject:**

| ❌ Salah | ✅ Benar | Kenapa |
|---|---|---|
| {X: In the morning} {V: is} {O: cold}. | {S: The morning} {V: is} {O: cold}. | *In the morning* = prepositional phrase (keterangan) |
| {X: Yesterday} {V: was raining}. | {S: It} {V: was raining} {K: yesterday}. | *Yesterday* = adverb (keterangan waktu) |
| {S: My brother} {X: he} {V: works} {K: here}. | {S: My brother} {V: works} {K: here}. | Subject ganda |

> [!WARNING]
> Verb **tidak pernah** berada di dalam prepositional phrase. Kalau kamu bingung mencari subject, coret
> dulu semua phrase yang diawali *of, in, on, at, by, with, for, from, during, between...*. Yang
> tersisa biasanya kerangka S + V.

## Apa yang bukan verb utama

Tiga bentuk ini **bukan** verb utama kalau berdiri sendiri:

| Bentuk | Tanpa auxiliary (❌ bukan verb) | Dengan auxiliary (✅ verb) |
|---|---|---|
| V-ing | the man *speaking* = pria **yang sedang** berbicara | {S: He} {V: is speaking}. = Dia sedang berbicara. |
| to + V1 | *to speak* = **untuk** berbicara | {S: He} {V: has to speak}. = Dia harus berbicara. |
| V3 | the letter *written* = surat **yang ditulis** | {S: The letter} {V: was written}. = Surat itu ditulis. |

Kombinasi yang **selalu salah**:

```text
modal + V-ing / to V / V3   →  ❌ can forming      ✅ can form        (bisa terbentuk)
be    + V1 / V2             →  ❌ is speak         ✅ is speaking      (sedang berbicara)
have  + V1 / V2             →  ❌ has wrote        ✅ has written      (sudah menulis)
```

## V2 atau V3? Keduanya berakhiran -ed

*opened, built, published* bisa berupa **V2** (verb utama, "membuka") atau **V3** (keterangan,
"yang dibuka"). Cara cepat membedakannya:

```mermaid
flowchart TD
  A["Ketemu kata -ed setelah noun"] --> B{"Ada verb lain di kalimat?"}
  B -->|tidak| C["Itu V2: verb utama"]
  B -->|ya| D{"Langsung diikuti object?"}
  D -->|ya| E["Kemungkinan V2: cek connector"]
  D -->|tidak, diikuti by / in / tahun| F["Itu V3: keterangan, verb utama ada di tempat lain"]
```

| Kalimat | Arti | Analisis |
|---|---|---|
| {S: The museum} {K: opened in 2015} {V: attracts} {O: many visitors}. | Museum yang dibuka tahun 2015 menarik banyak pengunjung. | *opened* = V3 keterangan, verb utama *attracts* |
| {S: The engineers} {V: designed} {O: a new bridge}. | Para insinyur merancang jembatan baru. | *designed* = V2, langsung diikuti object |
| {S: The report} {K: published by the ministry} {V: contains} {O: errors}. | Laporan yang diterbitkan kementerian itu memuat kesalahan. | *published by* = V3, verb utama *contains* |

## Alur mengerjakan soal Structure

```mermaid
flowchart TD
  A["Baca kalimat, abaikan pilihan dulu"] --> B["Coret keterangan K"]
  B --> C{"Subject utama ada?"}
  C -->|tidak| D["Pilih jawaban yang memberi subject"]
  C -->|ya| E{"Verb utama ada?"}
  E -->|tidak| F["Pilih jawaban yang memberi verb"]
  E -->|ya| G{"Verb = connector + 1?"}
  G -->|verb kelebihan| H["Pilih yang menambah connector atau mengubah verb jadi V-ing / V3"]
  G -->|connector kelebihan| I["Pilih yang menambah S + V"]
  G -->|pas| J["Kerangka OK: lanjut cek agreement, tense, kelas kata"]
```

> [!TIP]
> Di soal Structure, pilihan yang **paling panjang** atau yang punya *it/they* tambahan sering jadi
> pengecoh double subject. Hitung dulu verb dan connector-nya sebelum memilih.

## Jebakan yang sering muncul

| Jebakan | ❌ Salah | ✅ Benar |
|---|---|---|
| Pronoun tambahan setelah subject panjang | {S: The students} {K: who passed} {X: they} {V: received} {O: awards}. | {S: The students who passed} {V: received} {O: awards}. |
| Koma dianggap connector | {S: It} {V: rained}, {S: we} {V: stayed} {K: home}. | {S: It} {V: rained}, {C: so} {S: we} {V: stayed} {K: home}. |
| Connector dobel | {C: Because} {S: it} {V: rained}, {X: so} {S: we} {V: stayed}. | {C: Because} {S: it} {V: rained}, {S: we} {V: stayed}. |
| V-ing tanpa verb | {S: Swimming every day}. | {S: Swimming every day} {V: keeps} {O: you fit}. |
| Lupa verb setelah *There* | There {X: many books} {K: on the desk}. | There {V: are} {S: many books} {K: on the desk}. |

*Arti contoh benar: Para siswa yang lulus menerima penghargaan · Hujan turun, jadi kami tinggal di rumah ·
Karena hujan, kami tinggal · Berenang setiap hari membuatmu bugar · Ada banyak buku di atas meja.*

## Ringkasan satu layar

| Cek | Aturan |
|---|---|
| {S: S} | Harus ada 1 per clause; bukan prepositional phrase; tidak dobel |
| {V: V} | Harus ada 1 per clause; V-ing / to V / V3 butuh auxiliary |
| {C: C} | verb utama = connector + 1 |
| Auxiliary | modal + V1 · be + V-ing / V3 · have + V3 |
| -ed | Ada verb lain dan diikuti *by / in / tahun* → kemungkinan besar V3 keterangan |

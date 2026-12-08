---
format: 1
id: bept-preposition-appositive
course:
  slug: bept
  title: BEPT
  description: Persiapan Brawijaya English Proficiency Test (format TOEFL ITP) — Structure & Written Expression, Reading, Listening.
title: 'Object of Preposition & Appositive'
summary: Prepositional phrase dan appositive sama-sama "tempelan" yang tidak punya verb dan bukan subject. Cara mengenali, mencoretnya, dan memilih bentuk yang tepat setelah preposition.
order: 2
version: 1
status: draft
updated: '2026-12-08'
quiz:
  A: 15
  B: 10
  C: 7
objectives:
  - id: prep-phrase
    text: Mengenali prepositional phrase (preposition + object) dan tahu bahwa ia bukan subject dan tidak punya verb
  - id: prep-gerund
    text: 'Setelah preposition pakai noun atau V-ing, termasuk *to* sebagai preposition (look forward to, be used to)'
  - id: prep-pronoun
    text: Memakai object pronoun (me, him, her, us, them) setelah preposition
  - id: appositive
    text: Mengenali appositive, yaitu noun phrase penjelas yang diapit koma dan tidak punya verb
  - id: appositive-trap
    text: Menghindari jebakan appositive, seperti subject ganda, appositive yang diberi verb, atau connector tanpa clause
sources:
  - title: ETS — TOEFL ITP Test Content (Structure and Written Expression)
    url: https://www.ets.org/toefl/itp/test-content.html
  - title: Purdue OWL — Appositives
    url: https://owl.purdue.edu/owl/general_writing/grammar/appositives.html
  - title: Purdue OWL — Prepositions
    url: https://owl.purdue.edu/owl/general_writing/grammar/prepositions/index.html
  - title: Purdue OWL — Gerunds
    url: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - title: Purdue OWL — Pronoun Case
    url: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
questions:
  # ---------------------------------------------------------------- Tier A: mengenali pola
  - id: a01
    tier: A
    type: choice
    objective: prep-phrase
    prompt: 'Mana yang merupakan **prepositional phrase** dalam kalimat: *The keys on the table belong to my sister.*'
    choices: ['The keys', 'belong', 'on the table', 'my sister']
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The keys} {K: on the table} {V: belong} {K: to my sister}.

      Prepositional phrase = **preposition + object**. *on* (di atas) adalah preposition, *the table* object-nya. Jadi *on the table* satu paket keterangan.

      - *The keys* → subject.
      - *belong* → verb.
      - *my sister* → hanya object-nya saja. Phrase lengkapnya *to my sister*.

      - **Arti:** Kunci-kunci di atas meja itu milik kakak perempuanku.
      - **Kosakata:** *key* = kunci · *table* = meja · *belong to* = milik
    source: https://owl.purdue.edu/owl/general_writing/grammar/prepositions/index.html
  - id: a02
    tier: A
    type: choice
    objective: prep-phrase
    prompt: 'Apa **subject** kalimat ini: *In the middle of the night, the baby started crying.*'
    choices: ['In the middle', 'the night', 'the baby', 'crying']
    answer: C
    explanation: |
      **Kalimat lengkap:** {K: In the middle of the night}, {S: the baby} {V: started} {O: crying}.

      Coret semua prepositional phrase dulu: *In the middle* dan *of the night* sama-sama keterangan waktu. Yang tersisa: *the baby started crying*. Subject-nya *the baby*.

      - *the night* adalah object of preposition (dari *of*), jadi **tidak bisa** jadi subject.

      - **Arti:** Di tengah malam, bayi itu mulai menangis.
      - **Kosakata:** *in the middle of* = di tengah · *start* = mulai · *cry* = menangis
    source: https://owl.purdue.edu/owl/general_writing/grammar/prepositions/index.html
  - id: a03
    tier: A
    type: choice
    objective: prep-gerund
    prompt: She is interested in ____ photography.
    choices: ['learning', 'learn']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: She} {V: is} {O: interested} {K: in learning photography}.

      Setelah preposition (*in*) harus ada **noun**. Kalau isinya kegiatan, verb diubah jadi **V-ing** (gerund), yaitu *learning*. *learn* (V1) tidak boleh langsung setelah preposition.

      - **Arti:** Dia tertarik mempelajari fotografi.
      - **Kosakata:** *be interested in* = tertarik pada · *learn* = belajar · *photography* = fotografi
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - id: a04
    tier: A
    type: choice
    objective: prep-gerund
    prompt: Before ____ the room, please turn off the lights.
    choices: ['leave', 'leaving']
    answer: B
    explanation: |
      **Kalimat lengkap:** {K: Before leaving the room}, please {V: turn off} {O: the lights}.

      Di sini *before* dipakai sebagai **preposition** (tidak ada subject setelahnya), jadi diikuti V-ing: *leaving*.

      Bandingkan: *Before **you leave** the room* juga benar, karena di situ *before* jadi connector yang diikuti S + V.

      - **Arti:** Sebelum meninggalkan ruangan, tolong matikan lampunya.
      - **Kosakata:** *leave* = meninggalkan · *turn off* = mematikan · *light* = lampu
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - id: a05
    tier: A
    type: choice
    objective: prep-pronoun
    prompt: The teacher gave the books to ____.
    choices: ['us', 'we']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The teacher} {V: gave} {O: the books} {K: to us}.

      Setelah preposition (*to*) pakai **object pronoun**: *us*. *we* hanya untuk subject (*We read the books*).

      - **Arti:** Guru itu memberikan buku-buku itu kepada kami.
      - **Kosakata:** *give* (V2 *gave*) = memberi · *to us* = kepada kami
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: a06
    tier: A
    type: choice
    objective: prep-pronoun
    prompt: This secret is between you and ____.
    choices: ['I', 'me']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: This secret} {V: is} {K: between you and me}.

      *between* adalah preposition, jadi kedua object-nya harus object pronoun: *you* dan *me*. *between you and I* terdengar "sopan", tapi salah secara grammar.

      > Cara cek: hilangkan *you and*. *between ... me* ✅, *between ... I* ❌.

      - **Arti:** Rahasia ini hanya antara kamu dan aku.
      - **Kosakata:** *secret* = rahasia · *between* = di antara
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: a07
    tier: A
    type: choice
    objective: appositive
    prompt: 'Mana yang merupakan **appositive**: *Mr. Hadi, our math teacher, lives near the school.*'
    choices: ['Mr. Hadi', 'lives', 'near the school', 'our math teacher']
    answer: D
    explanation: |
      **Bedah kalimat:** {S: Mr. Hadi}, {K: our math teacher}, {V: lives} {K: near the school}.

      **Appositive** = noun phrase yang menjelaskan noun di sebelahnya, biasanya diapit koma. *our math teacher* menjelaskan siapa *Mr. Hadi*. Ia tidak punya verb dan boleh dicoret: *Mr. Hadi lives near the school* tetap kalimat lengkap.

      - *near the school* → prepositional phrase (keterangan tempat), bukan appositive.

      - **Arti:** Pak Hadi, guru matematika kami, tinggal di dekat sekolah.
      - **Kosakata:** *math teacher* = guru matematika · *live* = tinggal · *near* = dekat
    source: https://owl.purdue.edu/owl/general_writing/grammar/appositives.html
  - id: a08
    tier: A
    type: choice
    objective: appositive-trap
    prompt: 'Diagnosis kalimat ini: *Jakarta, the capital of Indonesia, it is very crowded.*'
    choices: ['Kurang subject', 'Kurang verb', 'Subject ganda', 'Sudah benar']
    answer: C
    explanation: |
      **Bedah kalimat:** {S: Jakarta}, {K: the capital of Indonesia}, {X: it} {V: is} {O: very crowded}.

      Coret appositive *the capital of Indonesia*. Yang tersisa: *Jakarta it is very crowded*. *Jakarta* sudah subject, jadi *it* menjadi **subject kedua**.

      - **Perbaikan:** {S: Jakarta}, {K: the capital of Indonesia}, {V: is} {O: very crowded}.
      - **Arti:** Jakarta, ibu kota Indonesia, sangat padat.
      - **Kosakata:** *capital* = ibu kota · *crowded* = padat, ramai
    source: https://owl.purdue.edu/owl/general_writing/grammar/appositives.html
  - id: a09
    tier: A
    type: choice
    objective: appositive-trap
    prompt: 'Diagnosis kalimat ini: *Bali, a popular island for tourists from around the world.*'
    choices: ['Kurang subject', 'Kurang verb', 'Subject ganda', 'Sudah benar']
    answer: B
    explanation: |
      **Bedah kalimat:** {S: Bali}, {K: a popular island for tourists from around the world}.

      Ada subject (*Bali*) dan appositive yang menjelaskannya, tapi **tidak ada verb**. Appositive tidak pernah punya verb, jadi kalimat ini belum selesai.

      - **Perbaikan:** {S: Bali} {V: is} {O: a popular island} {K: for tourists from around the world}.
      - **Arti:** Bali adalah pulau populer bagi wisatawan dari seluruh dunia.
      - **Kosakata:** *popular* = populer · *island* = pulau · *tourist* = wisatawan · *around the world* = seluruh dunia
    source: https://owl.purdue.edu/owl/general_writing/grammar/appositives.html
  - id: a10
    tier: A
    type: choice
    objective: prep-phrase
    prompt: 'Diagnosis kalimat ini: *During the holiday was very relaxing.*'
    choices: ['Kurang subject', 'Kurang verb', 'Subject ganda', 'Sudah benar']
    answer: A
    explanation: |
      **Bedah kalimat:** {K: During the holiday} {V: was} {O: very relaxing}.

      *During the holiday* adalah prepositional phrase (keterangan waktu), dan **prepositional phrase tidak bisa jadi subject**. Verb *was* ada, tapi subject-nya tidak ada.

      - **Perbaikan:** {S: The holiday} {V: was} {O: very relaxing}.
      - **Arti:** Liburannya sangat menenangkan.
      - **Kosakata:** *during* = selama · *holiday* = liburan · *relaxing* = menenangkan, santai
    source: https://owl.purdue.edu/owl/general_writing/grammar/prepositions/index.html
  - id: a11
    tier: A
    type: choice
    objective: prep-gerund
    prompt: He improved his English by ____ movies without subtitles.
    choices: ['watching', 'watch']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: He} {V: improved} {O: his English} {K: by watching movies without subtitles}.

      *by* (dengan cara) adalah preposition, jadi diikuti V-ing: *watching*.

      - **Arti:** Dia meningkatkan bahasa Inggrisnya dengan menonton film tanpa subtitle.
      - **Kosakata:** *improve* = meningkatkan · *by + V-ing* = dengan cara · *without* = tanpa · *subtitle* = teks terjemahan
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - id: a12
    tier: A
    type: choice
    objective: prep-gerund
    prompt: I am looking forward to ____ you next week.
    choices: ['see', 'seeing']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: I} {V: am looking forward} {K: to seeing you next week}.

      Jebakan klasik: *to* di sini **bukan** to-infinitive, tapi **preposition** yang menempel pada *look forward to*. Karena preposition, diikuti V-ing: *seeing*.

      > Cara cek: coba ganti dengan noun. *I am looking forward to **the trip*** ✅. Kalau bisa diisi noun, berarti *to* itu preposition.

      - **Arti:** Aku menantikan bertemu denganmu minggu depan.
      - **Kosakata:** *look forward to* = menantikan, tidak sabar menunggu · *see* = bertemu, melihat
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - id: a13
    tier: A
    type: choice
    objective: appositive
    prompt: 'Diagnosis kalimat ini: *My best friend, a nurse at the city hospital, works at night.*'
    choices: ['Kurang subject', 'Kurang verb', 'Subject ganda', 'Sudah benar']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: My best friend}, {K: a nurse at the city hospital}, {V: works} {K: at night}.

      Subject *My best friend*, appositive *a nurse at the city hospital* (diapit koma, tanpa verb), verb *works*. Satu subject, satu verb, tanpa connector. Lengkap.

      - **Arti:** Sahabatku, seorang perawat di rumah sakit kota, bekerja pada malam hari.
      - **Kosakata:** *best friend* = sahabat · *nurse* = perawat · *hospital* = rumah sakit · *at night* = pada malam hari
    source: https://owl.purdue.edu/owl/general_writing/grammar/appositives.html
  - id: a14
    tier: A
    type: choice
    objective: prep-phrase
    prompt: 'Apa **object of preposition** dalam phrase *with her younger brother*?'
    choices: ['with', 'her', 'younger', 'her younger brother']
    answer: D
    explanation: |
      **Bedah phrase:** {K: with {O: her younger brother}}.

      *with* adalah preposition. Object-nya adalah **seluruh noun phrase** setelahnya: *her younger brother*. *her* dan *younger* hanya penjelas untuk *brother*.

      - **Arti:** bersama adik laki-lakinya
      - **Kosakata:** *with* = bersama, dengan · *younger brother* = adik laki-laki
    source: https://owl.purdue.edu/owl/general_writing/grammar/prepositions/index.html
  - id: a15
    tier: A
    type: choice
    objective: prep-pronoun
    prompt: Please send the report to Mr. Budi and ____.
    choices: ['she', 'her']
    answer: B
    explanation: |
      **Kalimat lengkap:** {V: Please send} {O: the report} {K: to Mr. Budi and her}.

      Object dari *to* ada dua: *Mr. Budi* dan *her*. Keduanya object, jadi pakai *her*.

      > Cara cek: hilangkan *Mr. Budi and*. *send the report to her* ✅, *to she* ❌.

      - **Arti:** Tolong kirimkan laporannya kepada Pak Budi dan dia.
      - **Kosakata:** *send* = mengirim · *report* = laporan
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: a16
    tier: A
    type: choice
    objective: appositive
    prompt: ____, Lake Toba is the largest volcanic lake in Indonesia.
    choices: ['A popular tourist destination', 'It is a popular tourist destination', 'Is a popular tourist destination', 'Because a popular tourist destination']
    answer: A
    explanation: |
      **Kalimat lengkap:** {K: A popular tourist destination}, {S: Lake Toba} {V: is} {O: the largest volcanic lake} {K: in Indonesia}.

      Kalimat sesudah koma sudah lengkap (*Lake Toba is...*). Yang dibutuhkan hanya **appositive** di depan, yaitu noun phrase tanpa verb.

      - *It is...* → menambah S + V tanpa connector.
      - *Is...* → verb kedua tanpa connector.
      - *Because...* → connector tanpa S + V setelahnya.

      - **Arti:** Sebagai tujuan wisata yang populer, Danau Toba adalah danau vulkanik terbesar di Indonesia.
      - **Kosakata:** *tourist destination* = tujuan wisata · *largest* = terbesar · *volcanic lake* = danau vulkanik
    source: https://owl.purdue.edu/owl/general_writing/grammar/appositives.html
  - id: a17
    tier: A
    type: choice
    objective: prep-phrase
    prompt: Kata mana yang **bukan** preposition?
    choices: ['between', 'during', 'despite', 'although']
    answer: D
    explanation: |
      *although* (meskipun) adalah **connector**, jadi harus diikuti S + V:

      - {C: Although} {S: it} {V: rained}, ... ✅

      *despite* artinya sama (meskipun), tapi ia **preposition**, jadi diikuti noun atau V-ing:

      - {K: Despite the rain}, ... ✅

      *between* (di antara) dan *during* (selama) juga preposition.

      - **Arti:** *Although it rained* = Meskipun hujan turun · *Despite the rain* = Meskipun hujan
      - **Kosakata:** *between* = di antara · *during* = selama · *despite* = meskipun (+ noun) · *although* = meskipun (+ S + V)
    source: https://owl.purdue.edu/owl/general_writing/grammar/prepositions/index.html
  - id: a18
    tier: A
    type: choice
    objective: prep-gerund
    prompt: She left without ____ goodbye.
    choices: ['say', 'to say', 'saying', 'said']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: She} {V: left} {K: without saying goodbye}.

      *without* (tanpa) adalah preposition, jadi diikuti V-ing: *saying*.

      - *say* (V1), *to say* (to V), *said* (V2/V3) tidak boleh langsung setelah preposition.

      - **Arti:** Dia pergi tanpa mengucapkan selamat tinggal.
      - **Kosakata:** *leave* (V2 *left*) = pergi · *without* = tanpa · *say goodbye* = berpamitan
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - id: a19
    tier: A
    type: choice
    objective: appositive
    prompt: 'Apa **verb utama** kalimat ini: *The Komodo dragon, the largest lizard in the world, lives on a few islands in Indonesia.*'
    choices: ['Komodo', 'largest', 'lives', 'islands']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The Komodo dragon}, {K: the largest lizard in the world}, {V: lives} {K: on a few islands in Indonesia}.

      Coret appositive (*the largest lizard in the world*) dan prepositional phrase (*on a few islands in Indonesia*). Yang tersisa: *The Komodo dragon lives*. Verb-nya *lives*.

      - **Arti:** Komodo, kadal terbesar di dunia, hidup di beberapa pulau di Indonesia.
      - **Kosakata:** *dragon* = naga · *lizard* = kadal · *a few* = beberapa · *island* = pulau
    source: https://owl.purdue.edu/owl/general_writing/grammar/appositives.html
  - id: a20
    tier: A
    type: choice
    objective: prep-pronoun
    prompt: Everyone except ____ arrived on time.
    choices: ['he', 'his', 'himself', 'him']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: Everyone} {K: except him} {V: arrived} {K: on time}.

      *except* (kecuali) adalah preposition, jadi diikuti object pronoun: *him*.

      - *he* → subject pronoun.
      - *his* → kepemilikan (*his book*).
      - *himself* → reflexive, hanya dipakai kalau pelakunya orang yang sama.

      - **Arti:** Semua orang kecuali dia datang tepat waktu.
      - **Kosakata:** *except* = kecuali · *arrive* = tiba, datang · *on time* = tepat waktu
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html

  # ---------------------------------------------------------------- Tier B: format BEPT
  - id: b01
    tier: B
    type: choice
    objective: appositive
    prompt: ____, the Wright brothers built the first successful powered airplane.
    choices: ['Two bicycle makers from Ohio', 'They were two bicycle makers from Ohio', 'Were two bicycle makers from Ohio', 'Because two bicycle makers from Ohio']
    answer: A
    explanation: |
      **Kalimat lengkap:** {K: Two bicycle makers from Ohio}, {S: the Wright brothers} {V: built} {O: the first successful powered airplane}.

      Setelah koma sudah ada S + V lengkap. Isian hanya boleh berupa **appositive**, yaitu noun phrase tanpa verb.

      - *They were...* → S + V kedua tanpa connector.
      - *Were...* → verb kedua tanpa connector.
      - *Because...* → connector, tapi tidak ada S + V setelahnya.

      - **Arti:** Dua pembuat sepeda dari Ohio, Wright bersaudara, membuat pesawat bermesin pertama yang berhasil.
      - **Kosakata:** *bicycle maker* = pembuat sepeda · *successful* = berhasil · *powered airplane* = pesawat bermesin
    source: https://owl.purdue.edu/owl/general_writing/grammar/appositives.html
  - id: b02
    tier: B
    type: choice
    objective: appositive
    prompt: Marie Curie, ____, won two Nobel Prizes in two different sciences.
    choices: ['she was a physicist and chemist', 'was a physicist and chemist', 'who a physicist and chemist', 'a physicist and chemist']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: Marie Curie}, {K: a physicist and chemist}, {V: won} {O: two Nobel Prizes} {K: in two different sciences}.

      Verb utama *won* sudah ada. Bagian di antara koma harus **appositive**: noun phrase tanpa verb.

      - *she was...* → subject ganda dan verb kedua.
      - *was...* → verb kedua tanpa connector.
      - *who a physicist...* → connector *who* tanpa verb. Yang benar *who was a physicist and chemist*.

      - **Arti:** Marie Curie, seorang fisikawan dan ahli kimia, memenangkan dua Hadiah Nobel di dua bidang ilmu yang berbeda.
      - **Kosakata:** *physicist* = fisikawan · *chemist* = ahli kimia · *win* (V2 *won*) = memenangkan · *prize* = hadiah
    source: https://owl.purdue.edu/owl/general_writing/grammar/appositives.html
  - id: b03
    tier: B
    type: choice
    objective: prep-gerund
    prompt: Many people reduce stress by ____ regularly.
    choices: ['exercise', 'to exercise', 'exercising', 'they exercise']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: Many people} {V: reduce} {O: stress} {K: by exercising regularly}.

      *by* adalah preposition, jadi diikuti V-ing: *exercising*.

      - *exercise* (V1) dan *to exercise* tidak boleh setelah preposition.
      - *they exercise* menambah S + V tanpa connector.

      - **Arti:** Banyak orang mengurangi stres dengan berolahraga secara teratur.
      - **Kosakata:** *reduce* = mengurangi · *exercise* = berolahraga · *regularly* = secara teratur
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - id: b04
    tier: B
    type: choice
    objective: prep-phrase
    prompt: Despite ____, the football match continued.
    choices: ['it rained heavily', 'rained heavily', 'the rain was heavy', 'the heavy rain']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: Despite the heavy rain}, {S: the football match} {V: continued}.

      *Despite* (meskipun) adalah **preposition**, jadi diikuti noun phrase: *the heavy rain*. Tidak boleh diikuti S + V.

      - *it rained heavily* / *the rain was heavy* → clause. Pakai *Although* kalau ingin clause.
      - *rained heavily* → verb tanpa subject.

      - **Arti:** Meskipun hujan deras, pertandingan sepak bola tetap dilanjutkan.
      - **Kosakata:** *despite* = meskipun · *heavy rain* = hujan deras · *match* = pertandingan · *continue* = berlanjut
    source: https://owl.purdue.edu/owl/general_writing/grammar/prepositions/index.html
  - id: b05
    tier: B
    type: choice
    objective: prep-phrase
    prompt: ____ the early 19th century, most people in Europe lived in villages.
    choices: ['While', 'Because', 'During', 'Although']
    answer: C
    explanation: |
      **Kalimat lengkap:** {K: During the early 19th century}, {S: most people} {K: in Europe} {V: lived} {K: in villages}.

      Setelah isian hanya ada noun phrase (*the early 19th century*), tanpa verb. Jadi isiannya harus **preposition**: *During*.

      - *While*, *Because*, *Although* adalah connector, jadi harus diikuti S + V.

      - **Arti:** Pada awal abad ke-19, kebanyakan orang di Eropa tinggal di desa.
      - **Kosakata:** *during* = selama, pada masa · *century* = abad · *village* = desa
    source: https://owl.purdue.edu/owl/general_writing/grammar/prepositions/index.html
  - id: b06
    tier: B
    type: choice
    objective: prep-gerund
    prompt: The museum is famous for ____ a large collection of ancient coins.
    choices: ['has', 'to have', 'it has', 'having']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The museum} {V: is} {O: famous} {K: for having a large collection of ancient coins}.

      *for* adalah preposition, jadi diikuti V-ing: *having*.

      - *has* → verb kedua tanpa connector.
      - *to have* → *for to have* tidak pernah benar.
      - *it has* → S + V baru tanpa connector.

      - **Arti:** Museum itu terkenal karena memiliki koleksi koin kuno yang besar.
      - **Kosakata:** *famous for* = terkenal karena · *collection* = koleksi · *ancient* = kuno · *coin* = koin
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - id: b07
    tier: B
    type: choice
    objective: appositive
    prompt: Mount Bromo, ____ in East Java, attracts thousands of visitors every year.
    choices: ['an active volcano', 'is an active volcano', 'it is an active volcano', 'which an active volcano']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Mount Bromo}, {K: an active volcano in East Java}, {V: attracts} {O: thousands of visitors} {K: every year}.

      Verb utama *attracts* sudah ada, jadi bagian di antara koma harus **appositive** tanpa verb.

      - *is an active volcano* → verb kedua tanpa connector.
      - *it is...* → subject ganda.
      - *which an active volcano* → *which* butuh verb: *which is an active volcano*.

      - **Arti:** Gunung Bromo, gunung api aktif di Jawa Timur, menarik ribuan pengunjung setiap tahun.
      - **Kosakata:** *active volcano* = gunung api aktif · *attract* = menarik · *thousands of* = ribuan · *visitor* = pengunjung
    source: https://owl.purdue.edu/owl/general_writing/grammar/appositives.html
  - id: b08
    tier: B
    type: choice
    objective: prep-gerund
    prompt: Instead of ____ by car, many students now ride bicycles to campus.
    choices: ['travel', 'to travel', 'they travel', 'traveling']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: Instead of traveling by car}, {S: many students} {K: now} {V: ride} {O: bicycles} {K: to campus}.

      *Instead of* (alih-alih) adalah preposition, jadi diikuti V-ing: *traveling*.

      - **Arti:** Alih-alih bepergian dengan mobil, banyak mahasiswa sekarang naik sepeda ke kampus.
      - **Kosakata:** *instead of* = alih-alih, bukannya · *travel* = bepergian · *ride a bicycle* = naik sepeda
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - id: b09
    tier: B
    type: choice
    objective: prep-pronoun
    prompt: The manager divided the work between Rina and ____.
    choices: ['I', 'mine', 'me', 'myself']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The manager} {V: divided} {O: the work} {K: between Rina and me}.

      *between* adalah preposition, jadi object-nya pakai object pronoun: *me*.

      - *I* → subject pronoun.
      - *mine* → "milikku".
      - *myself* → hanya kalau pelakunya juga *I* (*I did it myself*).

      - **Arti:** Manajer itu membagi pekerjaan antara Rina dan aku.
      - **Kosakata:** *divide* = membagi · *work* = pekerjaan · *between* = antara
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: b10
    tier: B
    type: choice
    objective: appositive
    prompt: ____, Thomas Edison held more than 1,000 patents.
    choices: ['Was an American inventor', 'He was an American inventor', 'Who was an American inventor', 'An American inventor']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: An American inventor}, {S: Thomas Edison} {V: held} {O: more than 1,000 patents}.

      Setelah koma sudah ada S + V. Isian di depan cukup **appositive**.

      - *Was...* → verb tanpa subject dan tanpa connector.
      - *He was...* → clause kedua tanpa connector.
      - *Who was...* → adjective clause harus ditaruh **setelah** noun yang dijelaskan, bukan di awal kalimat.

      - **Arti:** Seorang penemu Amerika, Thomas Edison memegang lebih dari 1.000 paten.
      - **Kosakata:** *inventor* = penemu · *hold* (V2 *held*) = memegang, memiliki · *patent* = paten
    source: https://owl.purdue.edu/owl/general_writing/grammar/appositives.html
  - id: b11
    tier: B
    type: choice
    objective: prep-gerund
    prompt: The students were tired ____ studying for six hours.
    choices: ['because', 'after', 'so', 'when they']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The students} {V: were} {O: tired} {K: after studying for six hours}.

      Setelah isian ada *studying* (V-ing) tanpa subject. Yang bisa langsung diikuti V-ing adalah **preposition**: *after*.

      - *because* dan *so* adalah connector, harus diikuti S + V (*because they had studied...*).
      - *when they studying* → *they* butuh verb lengkap: *when they were studying*.

      - **Arti:** Para siswa kelelahan setelah belajar selama enam jam.
      - **Kosakata:** *tired* = lelah · *after* = setelah · *hour* = jam
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - id: b12
    tier: B
    type: choice
    objective: appositive
    prompt: Jakarta, ____, has a population of more than ten million people.
    choices: ['is the largest city in Indonesia', 'it is the largest city in Indonesia', 'that the largest city in Indonesia', 'the largest city in Indonesia']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: Jakarta}, {K: the largest city in Indonesia}, {V: has} {O: a population of more than ten million people}.

      Verb utama *has* sudah ada. Isian di antara koma harus appositive.

      - *is...* → verb kedua.
      - *it is...* → subject ganda + verb kedua.
      - *that the largest...* → *that* tidak dipakai untuk keterangan di antara koma, dan juga tidak ada verb.

      - **Arti:** Jakarta, kota terbesar di Indonesia, memiliki penduduk lebih dari sepuluh juta orang.
      - **Kosakata:** *largest* = terbesar · *population* = penduduk, populasi · *million* = juta
    source: https://owl.purdue.edu/owl/general_writing/grammar/appositives.html
  - id: b13
    tier: B
    type: choice
    objective: prep-gerund
    prompt: She apologized for ____ late to the meeting.
    choices: ['being', 'be', 'was', 'to be']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: She} {V: apologized} {K: for being late to the meeting}.

      *for* adalah preposition. Verb *be* juga harus jadi V-ing: *being*.

      - *be* (V1) dan *to be* tidak boleh setelah preposition.
      - *was* → verb kedua tanpa subject dan connector.

      - **Arti:** Dia meminta maaf karena terlambat datang ke rapat.
      - **Kosakata:** *apologize for* = meminta maaf karena · *late* = terlambat · *meeting* = rapat
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - id: b14
    tier: B
    type: choice
    objective: prep-phrase
    prompt: The novel ____ a young Indonesian writer was translated into twenty languages.
    choices: ['by', 'it by', 'was by', 'is by']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The novel} {K: by a young Indonesian writer} {V: was translated} {K: into twenty languages}.

      Verb utama *was translated* sudah ada. Isian cukup preposition *by* (oleh/karya), membentuk keterangan *by a young Indonesian writer*.

      - *it by* → subject ganda.
      - *was by* / *is by* → verb kedua tanpa connector.

      - **Arti:** Novel karya seorang penulis muda Indonesia itu diterjemahkan ke dalam dua puluh bahasa.
      - **Kosakata:** *novel* = novel · *writer* = penulis · *translate* = menerjemahkan · *language* = bahasa
    source: https://owl.purdue.edu/owl/general_writing/grammar/prepositions/index.html
  - id: b15
    tier: B
    type: choice
    objective: appositive
    prompt: Albert Einstein, ____ of the theory of relativity, was born in Germany.
    choices: ['he developed', 'the developer', 'developed', 'was the developer']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: Albert Einstein}, {K: the developer of the theory of relativity}, {V: was born} {K: in Germany}.

      Verb utama *was born* sudah ada. Bagian di antara koma harus appositive: noun phrase *the developer of...*.

      - *he developed* → subject ganda + verb kedua.
      - *developed* → kalimat jadi punya dua verb tanpa connector.
      - *was the developer* → verb kedua.

      - **Arti:** Albert Einstein, pencetus teori relativitas, lahir di Jerman.
      - **Kosakata:** *developer* = pengembang, pencetus · *theory of relativity* = teori relativitas · *be born* = lahir
    source: https://owl.purdue.edu/owl/general_writing/grammar/appositives.html
  - id: b16
    tier: B
    type: choice
    style: error
    objective: prep-gerund
    prompt: 'She is [[good]] at [[solve]] math [[problems]] [[quickly]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: She} {V: is} {O: good} {K: at {X: solve} math problems quickly}.

      *at* adalah preposition, jadi harus diikuti V-ing: *solving*.

      - **Perbaikan:** {S: She} {V: is} {O: good} {K: at solving math problems quickly}.
      - **Arti:** Dia pandai menyelesaikan soal matematika dengan cepat.
      - **Kosakata:** *be good at* = pandai dalam · *solve* = menyelesaikan · *problem* = soal, masalah · *quickly* = dengan cepat
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - id: b17
    tier: B
    type: choice
    style: error
    objective: prep-pronoun
    prompt: 'The [[letter]] was [[addressed]] to my brother and [[I]] [[last]] week.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The letter} {V: was addressed} {K: to my brother and {X: I}} {K: last week}.

      *to* adalah preposition, jadi kedua object-nya harus object form: *my brother* dan *me*.

      > Cara cek: hilangkan *my brother and*. *addressed to I* ❌ → *addressed to me* ✅.

      - **Perbaikan:** {S: The letter} {V: was addressed} {K: to my brother and me} {K: last week}.
      - **Arti:** Surat itu ditujukan kepada kakakku dan aku minggu lalu.
      - **Kosakata:** *letter* = surat · *be addressed to* = ditujukan kepada · *last week* = minggu lalu
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: b18
    tier: B
    type: choice
    style: error
    objective: appositive-trap
    prompt: 'Borobudur, [[a]] Buddhist temple [[in]] Central Java, [[it]] [[was]] built more than 1,000 years ago.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: Borobudur}, {K: a Buddhist temple in Central Java}, {X: it} {V: was built} {K: more than 1,000 years ago}.

      Coret appositive di antara koma, lalu lihat: *Borobudur it was built*. *it* adalah **subject kedua** untuk verb yang sama.

      - **Perbaikan:** {S: Borobudur}, {K: a Buddhist temple in Central Java}, {V: was built} {K: more than 1,000 years ago}.
      - **Arti:** Borobudur, sebuah candi Buddha di Jawa Tengah, dibangun lebih dari 1.000 tahun yang lalu.
      - **Kosakata:** *temple* = candi, kuil · *build* (V3 *built*) = membangun · *ago* = yang lalu
    source: https://owl.purdue.edu/owl/general_writing/grammar/appositives.html
  - id: b19
    tier: B
    type: choice
    style: error
    objective: prep-gerund
    prompt: 'After [[finish]] her [[degree]], Ayu [[worked]] as [[a]] journalist.'
    answer: A
    explanation: |
      **Bedah kalimat:** {K: After {X: finish} her degree}, {S: Ayu} {V: worked} {K: as a journalist}.

      Setelah *After* tidak ada subject, jadi *after* berfungsi sebagai **preposition** dan harus diikuti V-ing: *finishing*.

      - **Perbaikan:** {K: After finishing her degree}, {S: Ayu} {V: worked} {K: as a journalist}.
      - **Arti:** Setelah menyelesaikan kuliahnya, Ayu bekerja sebagai jurnalis.
      - **Kosakata:** *finish* = menyelesaikan · *degree* = gelar, kuliah · *as* = sebagai · *journalist* = jurnalis, wartawan
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - id: b20
    tier: B
    type: choice
    style: error
    objective: prep-gerund
    prompt: 'The [[decision]] was made [[by]] the committee [[without]] [[to ask]] the students.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The decision} {V: was made} {K: by the committee} {K: without {X: to ask} the students}.

      *without* adalah preposition, jadi diikuti V-ing: *asking*. Preposition + *to V* selalu salah.

      - **Perbaikan:** … {K: without asking the students}.
      - **Arti:** Keputusan itu dibuat oleh panitia tanpa bertanya kepada para mahasiswa.
      - **Kosakata:** *decision* = keputusan · *committee* = panitia, komite · *without* = tanpa · *ask* = bertanya
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - id: b21
    tier: B
    type: choice
    style: error
    objective: prep-phrase
    prompt: '[[In]] the [[library]] [[has]] many [[old]] books.'
    answer: A
    explanation: |
      **Bedah kalimat:** {X: In} the library {V: has} {O: many old books}.

      Verb *has* (memiliki) butuh subject. *In the library* adalah prepositional phrase, jadi **tidak bisa** jadi subject. Hapus *In* supaya *the library* menjadi subject.

      - **Perbaikan:** {S: The library} {V: has} {O: many old books}.
      - **Arti:** Perpustakaan itu memiliki banyak buku tua.
      - **Kosakata:** *library* = perpustakaan · *old* = tua, lama
    source: https://owl.purdue.edu/owl/general_writing/grammar/prepositions/index.html
  - id: b22
    tier: B
    type: choice
    style: error
    objective: appositive-trap
    prompt: 'Kartini, [[a pioneer]] of education for women in Indonesia, [[she]] [[was born]] [[in]] 1879.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: Kartini}, {K: a pioneer of education for women in Indonesia}, {X: she} {V: was born} {K: in 1879}.

      Appositive-nya panjang, jadi mudah lupa bahwa subject-nya sudah ada di awal (*Kartini*). *she* adalah subject ganda.

      - **Perbaikan:** {S: Kartini}, {K: a pioneer of education for women in Indonesia}, {V: was born} {K: in 1879}.
      - **Arti:** Kartini, pelopor pendidikan bagi perempuan di Indonesia, lahir pada tahun 1879.
      - **Kosakata:** *pioneer* = pelopor · *education* = pendidikan · *women* = perempuan · *be born* = lahir
    source: https://owl.purdue.edu/owl/general_writing/grammar/appositives.html
  - id: b23
    tier: B
    type: choice
    style: error
    objective: prep-gerund
    prompt: 'He [[insisted]] on [[pay]] for [[the]] [[dinner]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: He} {V: insisted} {K: on {X: pay} for the dinner}.

      *insist on* = bersikeras. *on* adalah preposition, jadi diikuti V-ing: *paying*.

      - **Perbaikan:** {S: He} {V: insisted} {K: on paying for the dinner}.
      - **Arti:** Dia bersikeras membayar makan malamnya.
      - **Kosakata:** *insist on* = bersikeras · *pay for* = membayar · *dinner* = makan malam
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - id: b24
    tier: B
    type: choice
    style: error
    objective: prep-pronoun
    prompt: 'The gift [[from]] [[they]] [[arrived]] [[yesterday]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The gift} {K: from {X: they}} {V: arrived} {K: yesterday}.

      *from* adalah preposition, jadi object-nya object pronoun: *them*.

      - **Perbaikan:** {S: The gift} {K: from them} {V: arrived} {K: yesterday}.
      - **Arti:** Hadiah dari mereka tiba kemarin.
      - **Kosakata:** *gift* = hadiah · *from* = dari · *arrive* = tiba · *yesterday* = kemarin
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: b25
    tier: B
    type: choice
    style: error
    objective: prep-gerund
    prompt: 'Many [[people]] are [[used]] to [[work]] [[from]] home now.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: Many people} {V: are} {O: used} {K: to {X: work} from home} {K: now}.

      *be used to* = **terbiasa**. *to* di sini adalah preposition, jadi diikuti V-ing: *working*.

      Jangan tertukar dengan *used to + V1* (dulu biasa): *I used to work from home* = Dulu aku biasa bekerja dari rumah.

      - **Perbaikan:** {S: Many people} {V: are} {O: used} {K: to working from home} {K: now}.
      - **Arti:** Banyak orang sekarang sudah terbiasa bekerja dari rumah.
      - **Kosakata:** *be used to + V-ing* = terbiasa · *work from home* = bekerja dari rumah
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html

  # ---------------------------------------------------------------- Tier C: kalimat panjang & jebakan
  - id: c01
    tier: C
    type: choice
    objective: appositive
    prompt: Isaac Newton, ____ who formulated the laws of motion, was also deeply interested in alchemy.
    choices: ['an English scientist', 'he was an English scientist', 'was an English scientist', 'an English scientist he']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Isaac Newton}, {K: an English scientist [{C: who} {V: formulated} {O: the laws of motion}]}, {V: was} {K: also deeply} {O: interested} {K: in alchemy}.

      Appositive boleh punya **adjective clause** di dalamnya (*who formulated...*). Verb *formulated* sah karena punya connector *who*. Verb utama kalimatnya tetap *was*.

      - *he was...* / *was...* → verb ketiga tanpa connector.
      - *an English scientist he* → *he* jadi subject ganda.

      - **Arti:** Isaac Newton, ilmuwan Inggris yang merumuskan hukum gerak, juga sangat tertarik pada alkimia.
      - **Kosakata:** *scientist* = ilmuwan · *formulate* = merumuskan · *laws of motion* = hukum gerak · *deeply* = sangat · *alchemy* = alkimia
    source: https://owl.purdue.edu/owl/general_writing/grammar/appositives.html
  - id: c02
    tier: C
    type: choice
    style: error
    objective: prep-gerund
    prompt: 'The [[ability]] of bats to find insects [[in]] complete darkness [[by]] [[use]] echoes is remarkable.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The ability} {K: of bats} {K: to find insects in complete darkness} {K: by {X: use} echoes} {V: is} {O: remarkable}.

      Subject-nya jauh dari verb, tapi kerangkanya sederhana: *The ability ... is remarkable*. Kesalahannya ada di keterangan: *by* adalah preposition, jadi harus *by using*.

      - **Perbaikan:** … {K: by using echoes} {V: is} {O: remarkable}.
      - **Arti:** Kemampuan kelelawar menemukan serangga dalam kegelapan total dengan menggunakan gema sungguh luar biasa.
      - **Kosakata:** *ability* = kemampuan · *bat* = kelelawar · *insect* = serangga · *darkness* = kegelapan · *echo* = gema · *remarkable* = luar biasa
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - id: c03
    tier: C
    type: choice
    objective: prep-gerund
    prompt: In addition to ____ coffee, Indonesia is one of the largest producers of palm oil in the world.
    choices: ['produce', 'producing', 'it produces', 'produced']
    answer: B
    explanation: |
      **Kalimat lengkap:** {K: In addition to producing coffee}, {S: Indonesia} {V: is} {O: one of the largest producers of palm oil} {K: in the world}.

      *In addition to* (selain) diakhiri *to*, tapi *to* di sini **preposition**. Cek dengan noun: *In addition to **coffee*** ✅. Jadi diikuti V-ing: *producing*.

      - *produce* → pola *to + V1* hanya untuk infinitive, bukan untuk *in addition to*.
      - *it produces* → S + V tanpa connector.
      - *produced* → V2/V3, tidak bisa setelah preposition.

      - **Arti:** Selain memproduksi kopi, Indonesia adalah salah satu produsen minyak kelapa sawit terbesar di dunia.
      - **Kosakata:** *in addition to* = selain · *produce* = memproduksi · *producer* = produsen · *palm oil* = minyak kelapa sawit
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - id: c04
    tier: C
    type: choice
    style: error
    objective: appositive-trap
    prompt: 'The Amazon, [[the]] largest tropical rainforest [[on]] Earth, [[it]] covers parts of [[nine]] countries.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The Amazon}, {K: the largest tropical rainforest on Earth}, {X: it} {V: covers} {O: parts of nine countries}.

      Subject *The Amazon* sudah ada sebelum appositive. *it* setelah koma kedua adalah subject ganda.

      - **Perbaikan:** {S: The Amazon}, {K: the largest tropical rainforest on Earth}, {V: covers} {O: parts of nine countries}.
      - **Arti:** Amazon, hutan hujan tropis terbesar di Bumi, mencakup sebagian wilayah sembilan negara.
      - **Kosakata:** *tropical rainforest* = hutan hujan tropis · *Earth* = Bumi · *cover* = mencakup, menutupi · *part* = bagian
    source: https://owl.purdue.edu/owl/general_writing/grammar/appositives.html
  - id: c05
    tier: C
    type: choice
    objective: prep-gerund
    prompt: Before ____ a final decision, the committee reviewed every application carefully.
    choices: ['make', 'to make', 'made', 'making']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: Before making a final decision}, {S: the committee} {V: reviewed} {O: every application} {K: carefully}.

      Setelah *Before* tidak ada subject, jadi *before* di sini adalah preposition dan diikuti V-ing: *making*.

      - *make* / *to make* → bentuk dasar dan to V tidak boleh setelah preposition.
      - *made* → V2/V3, juga tidak bisa langsung setelah *before*.

      - **Arti:** Sebelum membuat keputusan akhir, panitia memeriksa setiap lamaran dengan teliti.
      - **Kosakata:** *final decision* = keputusan akhir · *review* = memeriksa, meninjau · *application* = lamaran, pendaftaran · *carefully* = dengan teliti
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - id: c06
    tier: C
    type: choice
    style: error
    objective: prep-gerund
    prompt: 'Ki Hajar Dewantara, [[the]] founder of Taman Siswa, [[believed]] in [[educate]] children [[through]] their own culture.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: Ki Hajar Dewantara}, {K: the founder of Taman Siswa}, {V: believed} {K: in {X: educate} children through their own culture}.

      Appositive-nya benar dan tidak ada subject ganda. Kesalahannya setelah *believe in* (percaya pada): *in* adalah preposition, jadi harus *educating*.

      - **Perbaikan:** … {V: believed} {K: in educating children through their own culture}.
      - **Arti:** Ki Hajar Dewantara, pendiri Taman Siswa, percaya pada pendidikan anak-anak melalui budaya mereka sendiri.
      - **Kosakata:** *founder* = pendiri · *believe in* = percaya pada · *educate* = mendidik · *through* = melalui · *culture* = budaya
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - id: c07
    tier: C
    type: choice
    objective: prep-pronoun
    prompt: The disagreement between ____ lasted for several years.
    choices: ['he and his partner', 'him and his partner', 'he and him', 'his partner and he']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The disagreement} {K: between him and his partner} {V: lasted} {K: for several years}.

      Semua yang ada setelah *between* adalah object of preposition, jadi pronoun-nya *him*. Jangan terkecoh: *him* letaknya sebelum verb *lasted*, tapi ia tetap object, karena subject kalimatnya *The disagreement*.

      - *he and his partner* / *his partner and he* → *he* adalah subject pronoun.
      - *he and him* → bentuknya campur, dan tidak jelas siapa yang dimaksud.

      - **Arti:** Perselisihan antara dia dan rekannya berlangsung selama beberapa tahun.
      - **Kosakata:** *disagreement* = perselisihan · *partner* = rekan · *last* = berlangsung · *several* = beberapa
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: c08
    tier: C
    type: choice
    objective: appositive
    prompt: ____, Rachel Carson warned the public about the dangers of pesticides in her book Silent Spring.
    choices: ['A marine biologist and writer', 'She was a marine biologist and writer', 'Was a marine biologist and writer', 'Being that a marine biologist']
    answer: A
    explanation: |
      **Kalimat lengkap:** {K: A marine biologist and writer}, {S: Rachel Carson} {V: warned} {O: the public} {K: about the dangers of pesticides} {K: in her book Silent Spring}.

      Clause utama (*Rachel Carson warned...*) sudah lengkap. Isian di awal harus appositive.

      - *She was...* → clause kedua tanpa connector.
      - *Was...* → verb tanpa subject.
      - *Being that...* → bukan bentuk baku. *being* juga tidak bisa diikuti *that* + noun phrase.

      - **Arti:** Seorang ahli biologi kelautan dan penulis, Rachel Carson memperingatkan masyarakat tentang bahaya pestisida dalam bukunya *Silent Spring*.
      - **Kosakata:** *marine biologist* = ahli biologi kelautan · *warn* = memperingatkan · *the public* = masyarakat · *danger* = bahaya · *pesticide* = pestisida
    source: https://owl.purdue.edu/owl/general_writing/grammar/appositives.html
  - id: c09
    tier: C
    type: choice
    style: error
    objective: prep-gerund
    prompt: '[[Despite]] the heavy traffic, [[we]] arrived [[on]] time by [[take]] a shortcut.'
    answer: D
    explanation: |
      **Bedah kalimat:** {K: Despite the heavy traffic}, {S: we} {V: arrived} {K: on time} {K: by {X: take} a shortcut}.

      Ada tiga preposition: *Despite* (diikuti noun, benar), *on* (*on time*, benar), dan *by*. *by* harus diikuti V-ing: *taking*.

      - **Perbaikan:** … {K: by taking a shortcut}.
      - **Arti:** Meskipun lalu lintas padat, kami tiba tepat waktu dengan mengambil jalan pintas.
      - **Kosakata:** *traffic* = lalu lintas · *arrive* = tiba · *on time* = tepat waktu · *take a shortcut* = mengambil jalan pintas
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html
  - id: c10
    tier: C
    type: choice
    objective: appositive
    prompt: The Mahakam, ____, is an important transportation route for people living along its banks.
    choices: ['is the longest river in East Kalimantan', 'the longest river in East Kalimantan', 'it is the longest river in East Kalimantan', 'that the longest river in East Kalimantan']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The Mahakam}, {K: the longest river in East Kalimantan}, {V: is} {O: an important transportation route} {K: for people living along its banks}.

      Verb utama *is* ada setelah koma kedua, jadi isian di antara koma harus appositive. *living* di akhir bukan verb utama. Itu V-ing keterangan (orang-orang **yang tinggal**).

      - *is the longest...* → verb kedua tanpa connector.
      - *it is...* → subject ganda.
      - *that the longest...* → connector tanpa verb.

      - **Arti:** Mahakam, sungai terpanjang di Kalimantan Timur, adalah jalur transportasi penting bagi orang-orang yang tinggal di sepanjang tepiannya.
      - **Kosakata:** *longest* = terpanjang · *river* = sungai · *route* = jalur · *along* = di sepanjang · *bank* = tepi sungai
    source: https://owl.purdue.edu/owl/general_writing/grammar/appositives.html
  - id: c11
    tier: C
    type: choice
    style: error
    objective: prep-pronoun
    prompt: 'For [[I]], learning [[a]] new language is [[one]] of the [[best]] ways to understand another culture.'
    answer: A
    explanation: |
      **Bedah kalimat:** {K: For {X: I}}, {S: learning a new language} {V: is} {O: one of the best ways} {K: to understand another culture}.

      *For* adalah preposition, jadi object-nya harus *me*. Perhatikan juga: subject kalimat ini adalah **gerund** *learning a new language*, dan itu benar.

      - **Perbaikan:** {K: For me}, {S: learning a new language} {V: is} {O: one of the best ways} {K: to understand another culture}.
      - **Arti:** Bagiku, mempelajari bahasa baru adalah salah satu cara terbaik untuk memahami budaya lain.
      - **Kosakata:** *for me* = bagiku · *language* = bahasa · *one of the best ways* = salah satu cara terbaik · *understand* = memahami · *culture* = budaya
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: c12
    tier: C
    type: choice
    objective: prep-gerund
    prompt: After the earthquake, volunteers from many countries helped by ____ food, water, and medicine to the victims.
    choices: ['they delivered', 'delivered', 'delivering', 'to deliver']
    answer: C
    explanation: |
      **Kalimat lengkap:** {K: After the earthquake}, {S: volunteers} {K: from many countries} {V: helped} {K: by delivering food, water, and medicine to the victims}.

      Ada tiga prepositional phrase: *After the earthquake*, *from many countries*, dan *by ... to the victims*. Setelah *by* harus V-ing: *delivering*.

      - *they delivered* → S + V tanpa connector.
      - *delivered* / *to deliver* → tidak bisa setelah preposition.

      - **Arti:** Setelah gempa bumi, relawan dari banyak negara membantu dengan mengantarkan makanan, air, dan obat-obatan kepada para korban.
      - **Kosakata:** *earthquake* = gempa bumi · *volunteer* = relawan · *deliver* = mengantarkan · *medicine* = obat · *victim* = korban
    source: https://owl.purdue.edu/owl/general_writing/mechanics/gerunds_participles_and_infinitives/index.html

---

# Object of Preposition & Appositive

Di modul #1 kamu belajar "coret dulu semua keterangan, lalu cari S dan V". Modul ini membahas
**dua jenis keterangan yang paling sering dicoret**: *prepositional phrase* dan *appositive*.
Keduanya sering dipakai BEPT untuk menyembunyikan subject asli, atau sebagai pengecoh yang
diberi verb atau pronoun tambahan.

| Label | Di modul ini dipakai untuk |
|---|---|
| {S: S} | Subject |
| {V: V} | Verb utama |
| {O: O} | Object / pelengkap |
| {K: K} | Prepositional phrase **dan** appositive: keduanya boleh dicoret |
| {X: X} | Bagian yang salah |

## Di BEPT muncul seperti ini

**Structure:**

> ____, Thomas Edison held more than 1,000 patents.
>
> (A) Was an American inventor · (B) He was an American inventor · (C) Who was an American inventor · (D) An American inventor

{K: An American inventor}, {S: Thomas Edison} {V: held} {O: more than 1,000 patents}.

Setelah koma sudah ada S + V lengkap. Isian di depan tidak boleh membawa verb atau connector lagi,
jadi jawabannya **(D)**, sebuah appositive (noun phrase tanpa verb).

*Arti: Seorang penemu Amerika, Thomas Edison memegang lebih dari 1.000 paten.*

**Written Expression:**

> She is *good* (A) at *solve* (B) math *problems* (C) *quickly* (D).

{S: She} {V: is} {O: good} {K: at {X: solve} math problems quickly}.

*at* adalah preposition. Setelah preposition tidak boleh V1, harus V-ing: *solving*. Jawabannya
**(B)**.

*Arti: Dia pandai menyelesaikan soal matematika dengan cepat.*

## Bagian 1: Prepositional phrase

```text
prepositional phrase  =  preposition  +  object
                          in             the library
                          with           her younger brother
                          by             watching movies
                          between        you and me
```

Object of preposition bisa berupa:

| Object | Contoh | Arti |
|---|---|---|
| Noun / noun phrase | {K: in {O: the old library}} | di perpustakaan tua |
| Pronoun (bentuk object) | {K: for {O: them}} | untuk mereka |
| Gerund (V-ing) | {K: by {O: practicing every day}} | dengan berlatih setiap hari |

Tiga aturan yang paling sering diuji:

| Aturan | ❌ Salah | ✅ Benar |
|---|---|---|
| Prepositional phrase **bukan subject** | {X: In the library} {V: has} {O: many books}. | {S: The library} {V: has} {O: many books}. |
| Di dalam prepositional phrase **tidak ada verb** | {S: She} {V: is} {O: good} {K: at {X: solve} problems}. | {S: She} {V: is} {O: good} {K: at solving problems}. |
| Pronoun setelah preposition pakai **bentuk object** | {K: between you and {X: I}} | {K: between you and me} |

*Arti: Perpustakaan itu memiliki banyak buku · Dia pandai menyelesaikan soal · antara kamu dan aku.*

### Preposition yang sering muncul

| Preposition | Arti | Preposition | Arti |
|---|---|---|---|
| in, on, at | di | during | selama |
| of | dari (milik) | despite / in spite of | meskipun |
| by | oleh, dengan cara | instead of | alih-alih |
| with / without | dengan / tanpa | because of / due to | karena |
| between / among | di antara (2 / >2) | in addition to | selain |
| before / after | sebelum / sesudah | like / unlike | seperti / tidak seperti |
| for | untuk, selama | except | kecuali |

> [!WARNING]
> **Pasangan yang artinya sama tapi pola berbeda.** Ini favorit BEPT:
>
> | Preposition (+ noun / V-ing) | Connector (+ S + V) | Arti |
> |---|---|---|
> | despite / in spite of the rain | although it rained | meskipun |
> | because of the rain | because it rained | karena |
> | during the meeting | while they were meeting | selama / ketika |
>
> Lihat **setelah** celah: kalau hanya noun → pilih preposition. Kalau ada S + V → pilih connector.

### Preposition + V-ing

Kalau setelah preposition yang muncul adalah kegiatan, verb **wajib** diubah ke V-ing (gerund):

| ❌ Salah | ✅ Benar | Arti |
|---|---|---|
| interested in {X: learn} | interested in learning | tertarik belajar |
| without {X: to say} goodbye | without saying goodbye | tanpa berpamitan |
| by {X: use} echoes | by using echoes | dengan menggunakan gema |
| after {X: finish} work | after finishing work | setelah menyelesaikan pekerjaan |

### Jebakan *to*: preposition atau infinitive?

Sebagian besar *to* adalah to-infinitive (*want to go*). Tapi pada ungkapan berikut, *to* adalah
**preposition**, jadi diikuti **V-ing**:

| Ungkapan | Contoh | Arti |
|---|---|---|
| look forward to | I look forward to **meeting** you. | Aku menantikan bertemu denganmu. |
| be used to | She is used to **waking** up early. | Dia terbiasa bangun pagi. |
| object to | They objected to **paying** more. | Mereka keberatan membayar lebih. |
| in addition to | In addition to **teaching**, he writes. | Selain mengajar, dia menulis. |
| contribute to | Exercise contributes to **staying** healthy. | Olahraga berkontribusi untuk tetap sehat. |

> [!TIP]
> Tes cepat: ganti kata setelah *to* dengan noun. Kalau masih benar (*I look forward to **the trip***),
> berarti *to* itu preposition dan harus diikuti V-ing.

## Bagian 2: Appositive

**Appositive** adalah noun phrase yang ditaruh di sebelah noun lain untuk menjelaskannya. Biasanya
diapit koma, dan **tidak pernah punya verb**.

```text
Noun,  appositive (noun phrase tanpa verb),  verb ...
Jakarta, the capital of Indonesia,           is very crowded.

Appositive,  Noun  verb ...
A popular island,  Bali  attracts many tourists.
```

| Posisi | Contoh | Arti |
|---|---|---|
| Setelah subject | {S: Mr. Hadi}, {K: our math teacher}, {V: lives} {K: near the school}. | Pak Hadi, guru matematika kami, tinggal di dekat sekolah. |
| Di awal kalimat | {K: A popular tourist destination}, {S: Lake Toba} {V: is} {O: very large}. | Sebagai tujuan wisata populer, Danau Toba sangat luas. |
| Setelah object | {S: I} {V: met} {O: Ayu}, {K: a journalist from Malang}. | Aku bertemu Ayu, seorang jurnalis dari Malang. |

Appositive boleh panjang dan boleh mengandung adjective clause, asalkan clause itu punya connector
sendiri:

{S: Isaac Newton}, {K: an English scientist [{C: who} {V: formulated} {O: the laws of motion}]}, {V: was} {O: interested} {K: in alchemy}.

*Arti: Isaac Newton, ilmuwan Inggris yang merumuskan hukum gerak, tertarik pada alkimia.*

### Tiga jebakan appositive

| Jebakan | ❌ Salah | ✅ Benar |
|---|---|---|
| Subject ganda setelah appositive | {S: Jakarta}, {K: the capital}, {X: it} {V: is} {O: crowded}. | {S: Jakarta}, {K: the capital}, {V: is} {O: crowded}. |
| Appositive diberi verb | {S: Jakarta}, {X: is the capital}, {V: is} {O: crowded}. | {S: Jakarta}, {K: the capital}, {V: is} {O: crowded}. |
| Connector tanpa verb | {S: Jakarta}, {X: which the capital}, {V: is} {O: crowded}. | {S: Jakarta}, {K: which is the capital}, {V: is} {O: crowded}. |
| Tidak ada verb utama sama sekali | {S: Bali}, {K: a popular island}. | {S: Bali} {V: is} {O: a popular island}. |

*Arti: Jakarta, sang ibu kota, padat · Bali adalah pulau yang populer.*

> [!WARNING]
> Di soal Structure dengan pola **"Noun, ____, verb ..."**, jawabannya hampir selalu:
>
> - **noun phrase saja** (appositive), atau
> - **who/which + verb** (adjective clause).
>
> Pilihan yang berisi *it/he/she*, verb tanpa connector, atau connector tanpa verb hampir pasti salah.

## Alur mengerjakan soal

```mermaid
flowchart TD
  A["Lihat kata tepat sebelum celah"] --> B{"Preposition?"}
  B -->|ya| C["Isi dengan noun / object pronoun / V-ing"]
  B -->|tidak| D{"Celah diapit koma, atau di awal sebelum koma?"}
  D -->|ya| E{"Sisa kalimat sudah punya S + V?"}
  E -->|ya| F["Pilih appositive: noun phrase tanpa verb"]
  E -->|tidak| G["Pilih yang memberi S atau V yang kurang"]
  D -->|tidak| H["Kembali ke alur modul #1: hitung S, V, connector"]
```

## Ringkasan satu layar

| Cek | Aturan |
|---|---|
| Prepositional phrase | preposition + noun / object pronoun / V-ing · tidak punya verb · bukan subject |
| Preposition + kegiatan | selalu V-ing: *by using, without saying, before leaving* |
| *to* preposition | look forward to, be used to, object to, in addition to → + V-ing |
| Pronoun | setelah preposition: me, him, her, us, them (*between you and me*) |
| despite vs although | despite + noun · although + S + V |
| Appositive | noun phrase penjelas, diapit koma, **tanpa verb** |
| Setelah appositive | jangan ada *it/he/she* lagi: subject sudah ada di depan |

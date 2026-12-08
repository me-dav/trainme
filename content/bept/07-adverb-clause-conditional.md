---
format: 1
id: bept-adverb-clause
course:
  slug: bept
  title: BEPT
  description: Persiapan Brawijaya English Proficiency Test (format TOEFL ITP) — Structure & Written Expression, Reading, Listening.
title: Adverb Clause & Conditional
summary: 'Clause keterangan: waktu, sebab, pertentangan, tujuan, akibat, dan syarat. Beda because dan because of, so/such...that, too/enough, tiga tipe if, dan bentuk pendeknya.'
order: 7
version: 1
status: draft
updated: '2026-12-08'
quiz:
  A: 15
  B: 10
  C: 7
objectives:
  - id: avc-type
    text: 'Memilih connector sesuai makna: waktu, sebab, pertentangan, tujuan, syarat'
  - id: conj-vs-prep
    text: 'Connector + clause (because, although, while) vs preposition + noun (because of, despite, during)'
  - id: so-such
    text: 'Pola so + adj + that, such (a) + adj + noun + that, too + adj + to V, adj + enough'
  - id: conditional
    text: 'Conditional tipe 1, 2, 3, unless, dan inversi (Had I known, Were I, Should you)'
  - id: reduced
    text: 'Bentuk pendek adverb clause (While walking, Although tired) dengan subject yang tepat'
sources:
  - title: ETS — TOEFL ITP Test Content (Structure and Written Expression)
    url: https://www.ets.org/toefl/itp/test-content.html
  - title: Purdue OWL — Identifying Independent and Dependent Clauses
    url: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - title: Purdue OWL — Introduction to Verb Tenses
    url: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - title: Wikipedia — English conditional sentences
    url: https://en.wikipedia.org/wiki/English_conditional_sentences
questions:
  # ---------------------------------------------------------------- Tier A: mengenali pola
  - id: a01
    tier: A
    type: choice
    objective: conj-vs-prep
    prompt: ____ the rain, we stayed at home.
    choices: ['Because', 'Because of']
    answer: B
    explanation: |
      **Kalimat lengkap:** {K: Because of the rain}, {S: we} {V: stayed} {K: at home}.

      Setelah celah hanya ada noun (*the rain*), tanpa verb. Noun → **preposition**: *Because of*.

      - *Because* → connector, harus diikuti S + V (*Because it rained*).

      - **Arti:** Karena hujan, kami tetap di rumah.
      - **Kosakata:** *because of* = karena (+ noun) · *stay at home* = tetap di rumah
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: a02
    tier: A
    type: choice
    objective: conj-vs-prep
    prompt: ____ it was raining, we stayed at home.
    choices: ['Because', 'Because of']
    answer: A
    explanation: |
      **Kalimat lengkap:** {C: Because} {S: it} {V: was raining}, {S: we} {V: stayed} {K: at home}.

      Setelah celah ada clause (S *it* + V *was raining*). Clause → **connector**: *Because*.

      - *Because of* → preposition, hanya bisa diikuti noun.

      - **Arti:** Karena hujan turun, kami tetap di rumah.
      - **Kosakata:** *because* = karena (+ S + V)
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: a03
    tier: A
    type: choice
    objective: conj-vs-prep
    prompt: ____ he was tired, he finished the report.
    choices: ['Although', 'Despite']
    answer: A
    explanation: |
      **Kalimat lengkap:** {C: Although} {S: he} {V: was} {O: tired}, {S: he} {V: finished} {O: the report}.

      Setelah celah ada clause → connector *Although* (meskipun).

      - *Despite* → preposition, hanya diikuti noun atau V-ing (*Despite being tired*).

      - **Arti:** Meskipun dia lelah, dia menyelesaikan laporannya.
      - **Kosakata:** *although* = meskipun · *tired* = lelah · *report* = laporan
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: a04
    tier: A
    type: choice
    objective: conj-vs-prep
    prompt: ____ the traffic jam, she arrived on time.
    choices: ['Although', 'Despite']
    answer: B
    explanation: |
      **Kalimat lengkap:** {K: Despite the traffic jam}, {S: she} {V: arrived} {K: on time}.

      Setelah celah hanya noun (*the traffic jam*) → preposition *Despite*.

      - *Although* → harus diikuti S + V.

      - **Arti:** Meskipun macet, dia tiba tepat waktu.
      - **Kosakata:** *despite* = meskipun (+ noun) · *traffic jam* = kemacetan · *on time* = tepat waktu
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: a05
    tier: A
    type: choice
    objective: so-such
    prompt: The coffee was ____ hot that I couldn't drink it.
    choices: ['so', 'such']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The coffee} {V: was} {O: so hot} [{C: that} {S: I} {V: couldn't drink} {O: it}].

      Setelah celah langsung **adjective** (*hot*) → **so** + adj + that.

      - *such* → diikuti noun (*such hot coffee*).

      - **Arti:** Kopinya begitu panas sehingga aku tidak bisa meminumnya.
      - **Kosakata:** *so ... that* = begitu ... sehingga · *hot* = panas
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a06
    tier: A
    type: choice
    objective: so-such
    prompt: It was ____ a good movie that we watched it twice.
    choices: ['so', 'such']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: It} {V: was} {O: such a good movie} [{C: that} {S: we} {V: watched} {O: it} {K: twice}].

      Setelah celah ada **a + adj + noun** (*a good movie*) → **such**.

      - *so a good movie* → salah. *so* hanya langsung diikuti adjective/adverb.

      - **Arti:** Film itu begitu bagus sehingga kami menontonnya dua kali.
      - **Kosakata:** *such ... that* = begitu ... sehingga · *twice* = dua kali
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a07
    tier: A
    type: choice
    objective: conditional
    prompt: If it rains tomorrow, we ____ the trip.
    choices: ['will cancel', 'would have cancelled']
    answer: A
    explanation: |
      **Kalimat lengkap:** {C: If} {S: it} {V: rains} {K: tomorrow}, {S: we} {V: will cancel} {O: the trip}.

      **Tipe 1** (mungkin terjadi): *If + present, will + V1*.

      - *would have cancelled* → tipe 3, untuk masa lalu yang tidak terjadi.

      - **Arti:** Jika besok hujan, kami akan membatalkan perjalanannya.
      - **Kosakata:** *rain* = hujan · *cancel* = membatalkan · *trip* = perjalanan
    source: https://en.wikipedia.org/wiki/English_conditional_sentences
  - id: a08
    tier: A
    type: choice
    objective: conditional
    prompt: If I ____ rich, I would travel around the world.
    choices: ['am', 'were']
    answer: B
    explanation: |
      **Kalimat lengkap:** {C: If} {S: I} {V: were} {O: rich}, {S: I} {V: would travel} {K: around the world}.

      **Tipe 2** (khayalan sekarang, faktanya aku tidak kaya): *If + past, would + V1*. Untuk *be*, bentuk baku untuk semua subject adalah **were**.

      - *am* → tipe 1, tidak cocok dengan *would travel*.

      - **Arti:** Seandainya aku kaya, aku akan berkeliling dunia.
      - **Kosakata:** *rich* = kaya · *travel around the world* = berkeliling dunia
    source: https://en.wikipedia.org/wiki/English_conditional_sentences
  - id: a09
    tier: A
    type: choice
    objective: conditional
    prompt: If she had studied harder, she ____ the exam.
    choices: ['will pass', 'would pass', 'would have passed', 'passes']
    answer: C
    explanation: |
      **Kalimat lengkap:** {C: If} {S: she} {V: had studied} {K: harder}, {S: she} {V: would have passed} {O: the exam}.

      **Tipe 3** (penyesalan masa lalu): *If + had V3, would have + V3*. Faktanya: dia tidak belajar keras dan tidak lulus.

      - *will pass* / *passes* → tipe 1.
      - *would pass* → tipe 2.

      - **Arti:** Seandainya dia belajar lebih keras, dia pasti lulus ujian.
      - **Kosakata:** *study harder* = belajar lebih keras · *pass* = lulus
    source: https://en.wikipedia.org/wiki/English_conditional_sentences
  - id: a10
    tier: A
    type: choice
    objective: avc-type
    prompt: You will not pass ____ you study harder.
    choices: ['if', 'because', 'although', 'unless']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: You} {V: will not pass} {C: unless} {S: you} {V: study} {K: harder}.

      *unless* = **kecuali jika / jika tidak**. Kamu tidak akan lulus kecuali kamu belajar lebih keras.

      - *if* → "jika kamu belajar lebih keras, kamu tidak lulus". Tidak logis.
      - *because* / *although* → maknanya tidak cocok.

      - **Arti:** Kamu tidak akan lulus kecuali kamu belajar lebih keras.
      - **Kosakata:** *unless* = kecuali jika · *pass* = lulus
    source: https://en.wikipedia.org/wiki/English_conditional_sentences
  - id: a11
    tier: A
    type: choice
    objective: avc-type
    prompt: She went to bed early ____ she could wake up for the sunrise.
    choices: ['although', 'unless', 'because of', 'so that']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: She} {V: went} {K: to bed early} {C: so that} {S: she} {V: could wake up} {K: for the sunrise}.

      Tidur cepat **supaya** bisa bangun → tujuan → *so that*. Petunjuknya modal *could*.

      - *although* → pertentangan. *unless* → syarat.
      - *because of* → preposition, tidak bisa diikuti clause.

      - **Arti:** Dia tidur lebih awal supaya bisa bangun untuk melihat matahari terbit.
      - **Kosakata:** *so that* = supaya · *wake up* = bangun · *sunrise* = matahari terbit
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: a12
    tier: A
    type: choice
    objective: reduced
    prompt: 'Bentuk pendek yang benar dari *While she was walking home, she saw an accident* adalah ...'
    choices: ['While walked home, she saw an accident.', 'While she walking home, she saw an accident.', 'While was walking home, she saw an accident.', 'While walking home, she saw an accident.']
    answer: D
    explanation: |
      **Kalimat lengkap:** {C: While} {K: walking home}, {S: she} {V: saw} {O: an accident}.

      Kalau subject kedua clause sama (*she*), adverb clause bisa dipendekkan: buang **subject + be**, lalu sisakan V-ing. *while she was walking* → *while walking*.

      - (A) *walked* → aktif harus V-ing.
      - (B) *she walking* → subject tanpa verb lengkap.
      - (C) *was walking* → verb tanpa subject.

      - **Arti:** Saat berjalan pulang, dia melihat sebuah kecelakaan.
      - **Kosakata:** *while* = saat, sambil · *walk home* = berjalan pulang · *accident* = kecelakaan
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: a13
    tier: A
    type: choice
    objective: so-such
    prompt: He is ____ young to drive a car.
    choices: ['so', 'such', 'too', 'enough']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: He} {V: is} {O: too young} {K: to drive a car}.

      Pola **too + adj + to V** = terlalu ... untuk (sehingga tidak bisa).

      - *so young to* → *so* butuh *that* + clause.
      - *such young* → *such* butuh noun.
      - *enough young* → *enough* diletakkan **setelah** adjective, dan maknanya terbalik.

      - **Arti:** Dia terlalu muda untuk menyetir mobil.
      - **Kosakata:** *too* = terlalu · *young* = muda · *drive* = menyetir
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a14
    tier: A
    type: choice
    objective: so-such
    prompt: The room is big ____ for twenty people.
    choices: ['so', 'too', 'very', 'enough']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The room} {V: is} {O: big enough} {K: for twenty people}.

      Pola **adj + enough** = cukup ... (enough diletakkan **setelah** adjective).

      - *big so* / *big too* / *big very* → kata-kata itu harus di **depan** adjective.

      - **Arti:** Ruangan itu cukup besar untuk dua puluh orang.
      - **Kosakata:** *enough* = cukup · *big* = besar
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: a15
    tier: A
    type: choice
    objective: avc-type
    prompt: Hubungan makna yang dibawa oleh *even though* adalah ...
    choices: ['waktu', 'sebab', 'pertentangan', 'tujuan']
    answer: C
    explanation: |
      *even though* (walaupun) = **pertentangan**, satu kelompok dengan *although* dan *though*.

      - {C: Even though} {S: it} {V: was} {O: late}, {S: the shop} {V: was} {K: still} {O: open}.

      Waktu = *when, while, after*. Sebab = *because, since, as*. Tujuan = *so that, in order that*.

      - **Arti:** Walaupun sudah larut, tokonya masih buka.
      - **Kosakata:** *even though* = walaupun · *late* = larut · *still* = masih
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: a16
    tier: A
    type: choice
    objective: conditional
    prompt: ____ I known about the party, I would have come.
    choices: ['If', 'Had', 'Have', 'Did']
    answer: B
    explanation: |
      **Kalimat lengkap:** {V: Had} {S: I} {V: known} {K: about the party}, {S: I} {V: would have come}.

      Ini tipe 3 dengan **inversi**: *If I had known* → *Had I known* (*if* dibuang, *had* pindah ke depan subject).

      - *If I known* → *had* hilang.
      - *Have* / *Did* → tidak membentuk tipe 3.

      - **Arti:** Seandainya aku tahu tentang pesta itu, aku pasti datang.
      - **Kosakata:** *know* (V3 *known*) = tahu · *party* = pesta
    source: https://en.wikipedia.org/wiki/English_conditional_sentences
  - id: a17
    tier: A
    type: choice
    objective: avc-type
    prompt: 'Diagnosis kalimat ini: *When I arrived at the station.*'
    choices: ['Kurang subject', 'Subject ganda', 'Sudah benar', 'Kurang clause utama']
    answer: D
    explanation: |
      **Bedah kalimat:** {C: When} {S: I} {V: arrived} {K: at the station}.

      1 verb, 1 connector. Rumusnya verb = connector + 1, jadi masih kurang 1 clause. Adverb clause tidak bisa berdiri sendiri.

      - **Perbaikan:** {C: When} {S: I} {V: arrived} {K: at the station}, {S: the train} {V: had left}.
      - **Arti:** Ketika aku tiba di stasiun, keretanya sudah berangkat.
      - **Kosakata:** *arrive* = tiba · *station* = stasiun · *leave* (V3 *left*) = berangkat
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: a18
    tier: A
    type: choice
    objective: conj-vs-prep
    prompt: We played cards ____ the flight.
    choices: ['while', 'when', 'during', 'as']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: We} {V: played} {O: cards} {K: during the flight}.

      Setelah celah hanya noun (*the flight*) → preposition *during* (selama).

      - *while* / *when* / *as* → connector, harus diikuti S + V (*while we were flying*).

      - **Arti:** Kami bermain kartu selama penerbangan.
      - **Kosakata:** *play cards* = bermain kartu · *during* = selama · *flight* = penerbangan
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: a19
    tier: A
    type: choice
    objective: reduced
    prompt: 'Diagnosis kalimat ini: *Although tired, the runners continued the race.*'
    choices: ['Kurang verb', 'Subject ganda', 'Sudah benar', 'Connector dobel']
    answer: C
    explanation: |
      **Kalimat lengkap:** {C: Although} {K: tired}, {S: the runners} {V: continued} {O: the race}.

      Bentuk pendek dari *Although they were tired*. Subject dan *be* dibuang karena pelakunya sama dengan subject utama (*the runners*). Benar.

      - **Arti:** Meskipun lelah, para pelari melanjutkan lomba.
      - **Kosakata:** *runner* = pelari · *continue* = melanjutkan · *race* = lomba lari
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: a20
    tier: A
    type: choice
    objective: avc-type
    prompt: ____ you finish your homework, you can watch TV.
    choices: ['As soon as', 'Despite', 'During', 'Because of']
    answer: A
    explanation: |
      **Kalimat lengkap:** {C: As soon as} {S: you} {V: finish} {O: your homework}, {S: you} {V: can watch} {O: TV}.

      Setelah celah ada clause (*you finish*) → connector. *As soon as* = segera setelah.

      - *Despite* / *During* / *Because of* → preposition, tidak bisa diikuti clause.

      - **Arti:** Segera setelah kamu menyelesaikan PR-mu, kamu boleh menonton TV.
      - **Kosakata:** *as soon as* = segera setelah · *finish* = menyelesaikan · *homework* = PR
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html

  # ---------------------------------------------------------------- Tier B: format BEPT
  - id: b01
    tier: B
    type: choice
    objective: avc-type
    prompt: ____ the Krakatoa eruption of 1883 was heard thousands of kilometers away, it is considered one of the loudest sounds in recorded history.
    choices: ['Despite', 'Although', 'Due to', 'Because']
    answer: D
    explanation: |
      **Kalimat lengkap:** {C: Because} {S: the Krakatoa eruption of 1883} {V: was heard} {K: thousands of kilometers away}, {S: it} {V: is considered} {O: one of the loudest sounds in recorded history}.

      Setelah celah ada clause (*was heard*), jadi butuh connector. Terdengar ribuan km → **karena itu** dianggap salah satu suara terkeras → *Because*.

      - *Despite* / *Due to* → preposition.
      - *Although* → pertentangan, maknanya tidak cocok.

      - **Arti:** Karena letusan Krakatau tahun 1883 terdengar hingga ribuan kilometer jauhnya, letusan itu dianggap salah satu suara paling keras dalam sejarah yang tercatat.
      - **Kosakata:** *eruption* = letusan · *be considered* = dianggap · *loud* = keras · *recorded history* = sejarah yang tercatat
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: b02
    tier: B
    type: choice
    objective: conj-vs-prep
    prompt: ____ its small size, the hummingbird can fly backward.
    choices: ['Although', 'Even though', 'Because', 'Despite']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: Despite its small size}, {S: the hummingbird} {V: can fly} {K: backward}.

      Setelah celah hanya noun phrase (*its small size*) → preposition. Maknanya pertentangan → *Despite*.

      - *Although* / *Even though* → connector, harus diikuti S + V.
      - *Because* → connector, dan maknanya juga tidak cocok.

      - **Arti:** Meskipun ukurannya kecil, burung kolibri bisa terbang mundur.
      - **Kosakata:** *despite* = meskipun · *size* = ukuran · *hummingbird* = burung kolibri · *backward* = mundur
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: b03
    tier: B
    type: choice
    objective: conj-vs-prep
    prompt: The bridge was closed ____ the strong winds.
    choices: ['because', 'since', 'because of', 'so that']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The bridge} {V: was closed} {K: because of the strong winds}.

      Setelah celah hanya noun (*the strong winds*) → *because of*.

      - *because* / *since* / *so that* → connector, harus diikuti clause.

      - **Arti:** Jembatan itu ditutup karena angin kencang.
      - **Kosakata:** *close* = menutup · *strong wind* = angin kencang
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: b04
    tier: B
    type: choice
    objective: so-such
    prompt: The lecture was ____ boring that many students fell asleep.
    choices: ['such', 'very', 'so', 'too']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The lecture} {V: was} {O: so boring} [{C: that} {S: many students} {V: fell} {O: asleep}].

      Adjective (*boring*) + *that* + clause → **so**.

      - *such* → butuh noun.
      - *very* / *too* → tidak berpasangan dengan *that*.

      - **Arti:** Kuliah itu begitu membosankan sehingga banyak mahasiswa tertidur.
      - **Kosakata:** *lecture* = kuliah · *boring* = membosankan · *fall asleep* = tertidur
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: b05
    tier: B
    type: choice
    objective: avc-type
    prompt: ____ water is heated to 100 degrees Celsius at sea level, it boils.
    choices: ['During', 'Despite', 'When', 'Because of']
    answer: C
    explanation: |
      **Kalimat lengkap:** {C: When} {S: water} {V: is heated} {K: to 100 degrees Celsius at sea level}, {S: it} {V: boils}.

      Setelah celah ada clause → connector waktu/syarat: *When*.

      - *During*, *Despite*, *Because of* → preposition.

      - **Arti:** Ketika air dipanaskan hingga 100 derajat Celsius di permukaan laut, air itu mendidih.
      - **Kosakata:** *heat* = memanaskan · *sea level* = permukaan laut · *boil* = mendidih
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: b06
    tier: B
    type: choice
    objective: conditional
    prompt: If the government ____ more trees, the floods would not be so severe.
    choices: ['plants', 'planted', 'will plant', 'has planted']
    answer: B
    explanation: |
      **Kalimat lengkap:** {C: If} {S: the government} {V: planted} {O: more trees}, {S: the floods} {V: would not be} {O: so severe}.

      Clause utama memakai *would + V1* → **tipe 2** → if-clause pakai **past**: *planted*.

      - *plants* / *will plant* → tipe 1.
      - *has planted* → tidak dipakai di pola tipe 2.

      - **Arti:** Seandainya pemerintah menanam lebih banyak pohon, banjirnya tidak akan separah ini.
      - **Kosakata:** *government* = pemerintah · *plant* = menanam · *flood* = banjir · *severe* = parah
    source: https://en.wikipedia.org/wiki/English_conditional_sentences
  - id: b07
    tier: B
    type: choice
    objective: avc-type
    prompt: She saved money for years ____ she could study abroad.
    choices: ['such that', 'in order to', 'because of', 'so that']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: She} {V: saved} {O: money} {K: for years} {C: so that} {S: she} {V: could study} {K: abroad}.

      Tujuan + clause (S *she* + V *could study*) → *so that*.

      - *in order to* → diikuti V1 tanpa subject (*in order to study*).
      - *such that* → bukan pola tujuan di sini.
      - *because of* → preposition.

      - **Arti:** Dia menabung selama bertahun-tahun supaya bisa kuliah di luar negeri.
      - **Kosakata:** *save money* = menabung · *so that* = supaya · *abroad* = di luar negeri
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: b08
    tier: B
    type: choice
    objective: reduced
    prompt: ____ studying in Malang, Rina joined a hiking club.
    choices: ['During', 'Despite', 'While', 'Because of']
    answer: C
    explanation: |
      **Kalimat lengkap:** {C: While} {K: studying in Malang}, {S: Rina} {V: joined} {O: a hiking club}.

      Bentuk pendek dari *While she was studying*. *While* + V-ing (waktu bersamaan).

      - *During* → diikuti noun, bukan V-ing (*during her studies*).
      - *Despite* / *Because of* + V-ing memang mungkin secara grammar, tapi maknanya (meskipun / karena kuliah) tidak logis.

      - **Arti:** Saat kuliah di Malang, Rina bergabung dengan klub pendakian.
      - **Kosakata:** *while* = saat, selagi · *join* = bergabung · *hiking club* = klub pendakian
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: b09
    tier: B
    type: choice
    objective: so-such
    prompt: It was ____ difficult exam that only a few students passed.
    choices: ['so', 'so a', 'too', 'such a']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: It} {V: was} {O: such a difficult exam} [{C: that} {S: only a few students} {V: passed}].

      Ada noun (*exam*) setelah adjective → **such a** + adj + noun + that.

      - *so* / *so a* → *so* tidak bisa diikuti noun phrase seperti ini.
      - *too* → tidak berpasangan dengan *that*.

      - **Arti:** Ujiannya begitu sulit sehingga hanya sedikit siswa yang lulus.
      - **Kosakata:** *difficult* = sulit · *a few* = sedikit · *pass* = lulus
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: b10
    tier: B
    type: choice
    objective: avc-type
    prompt: You cannot enter the laboratory ____ you wear safety glasses.
    choices: ['if', 'because', 'so that', 'unless']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: You} {V: cannot enter} {O: the laboratory} {C: unless} {S: you} {V: wear} {O: safety glasses}.

      Tidak boleh masuk **kecuali jika** memakai kacamata → *unless*.

      - *if* → "tidak boleh masuk jika memakai kacamata". Terbalik.
      - *because* / *so that* → maknanya tidak cocok.

      - **Arti:** Kamu tidak boleh masuk laboratorium kecuali jika memakai kacamata pengaman.
      - **Kosakata:** *enter* = masuk · *laboratory* = laboratorium · *wear* = memakai · *safety glasses* = kacamata pengaman
    source: https://en.wikipedia.org/wiki/English_conditional_sentences
  - id: b11
    tier: B
    type: choice
    objective: avc-type
    prompt: ____ the professor had explained the theory twice, some students were still confused.
    choices: ['Because', 'Despite', 'Even though', 'Unless']
    answer: C
    explanation: |
      **Kalimat lengkap:** {C: Even though} {S: the professor} {V: had explained} {O: the theory} {K: twice}, {S: some students} {V: were} {K: still} {O: confused}.

      Sudah dijelaskan dua kali, **tapi** masih bingung → pertentangan + clause → *Even though*.

      - *Because* → sebab, tidak logis.
      - *Despite* → preposition.
      - *Unless* → syarat.

      - **Arti:** Walaupun profesor itu sudah menjelaskan teorinya dua kali, beberapa mahasiswa masih bingung.
      - **Kosakata:** *explain* = menjelaskan · *theory* = teori · *twice* = dua kali · *confused* = bingung
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: b12
    tier: B
    type: choice
    objective: conditional
    prompt: If the scientists had collected more data, they ____ a different conclusion.
    choices: ['will reach', 'would reach', 'reach', 'might have reached']
    answer: D
    explanation: |
      **Kalimat lengkap:** {C: If} {S: the scientists} {V: had collected} {O: more data}, {S: they} {V: might have reached} {O: a different conclusion}.

      *had collected* → **tipe 3** → clause utama: *would/could/might + have + V3*.

      - *will reach* / *reach* → tipe 1.
      - *would reach* → tipe 2.

      - **Arti:** Seandainya para ilmuwan mengumpulkan lebih banyak data, mereka mungkin akan sampai pada kesimpulan yang berbeda.
      - **Kosakata:** *collect* = mengumpulkan · *data* = data · *reach a conclusion* = sampai pada kesimpulan
    source: https://en.wikipedia.org/wiki/English_conditional_sentences
  - id: b13
    tier: B
    type: choice
    objective: so-such
    prompt: The box was too heavy ____ by one person.
    choices: ['to be carried', 'carrying', 'to carry it', 'that carried']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The box} {V: was} {O: too heavy} {K: to be carried by one person}.

      Pola *too + adj + to V*. Kotak itu **diangkat** (pasif, ada *by*) → *to be carried*.

      - *carrying* → bukan pola *too ... to*.
      - *to carry it* → *it* berlebih, karena kotaknya sudah menjadi subject.
      - *that carried* → *too* tidak berpasangan dengan *that*.

      - **Arti:** Kotak itu terlalu berat untuk diangkat oleh satu orang.
      - **Kosakata:** *heavy* = berat · *carry* = mengangkat, membawa
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: b14
    tier: B
    type: choice
    objective: avc-type
    prompt: ____ the sun set, the temperature dropped quickly.
    choices: ['As soon as', 'During', 'Despite', 'In spite']
    answer: A
    explanation: |
      **Kalimat lengkap:** {C: As soon as} {S: the sun} {V: set}, {S: the temperature} {V: dropped} {K: quickly}.

      Clause (*the sun set*) → connector waktu: *As soon as* (segera setelah).

      - *During* / *Despite* → preposition.
      - *In spite* → harus *in spite of*, dan itu pun preposition.

      - **Arti:** Segera setelah matahari terbenam, suhu turun dengan cepat.
      - **Kosakata:** *sun set* = matahari terbenam · *temperature* = suhu · *drop* = turun
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: b15
    tier: B
    type: choice
    objective: conditional
    prompt: Were I in your position, I ____ the offer.
    choices: ['will accept', 'would accept', 'accept', 'accepted']
    answer: B
    explanation: |
      **Kalimat lengkap:** {V: Were} {S: I} {K: in your position}, {S: I} {V: would accept} {O: the offer}.

      *Were I ...* = inversi dari *If I were ...* → **tipe 2** → *would + V1*.

      - *will accept* / *accept* → tipe 1.
      - *accepted* → bukan pola clause utama tipe 2.

      - **Arti:** Seandainya aku berada di posisimu, aku akan menerima tawaran itu.
      - **Kosakata:** *position* = posisi · *accept* = menerima · *offer* = tawaran
    source: https://en.wikipedia.org/wiki/English_conditional_sentences
  - id: b16
    tier: B
    type: choice
    style: error
    objective: conj-vs-prep
    prompt: '[[Despite]] the road [[was]] slippery, the driver [[did not]] [[slow]] down.'
    answer: A
    explanation: |
      **Bedah kalimat:** {X: Despite} {S: the road} {V: was} {O: slippery}, {S: the driver} {V: did not slow down}.

      Setelah *Despite* ada clause (*the road was*). *Despite* hanya untuk noun, jadi ganti dengan connector *Although*.

      - **Perbaikan:** {C: Although} {S: the road} {V: was} {O: slippery}, {S: the driver} {V: did not slow down}.
      - **Arti:** Meskipun jalannya licin, pengemudi itu tidak memperlambat laju.
      - **Kosakata:** *slippery* = licin · *driver* = pengemudi · *slow down* = memperlambat
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: b17
    tier: B
    type: choice
    style: error
    objective: conj-vs-prep
    prompt: 'The [[concert]] was [[cancelled]] [[because]] the [[heavy rain]].'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The concert} {V: was cancelled} {X: because} the heavy rain.

      Setelah *because* hanya ada noun (*the heavy rain*). Untuk noun, pakai *because of*.

      - **Perbaikan:** {S: The concert} {V: was cancelled} {K: because of the heavy rain}.
      - **Arti:** Konser itu dibatalkan karena hujan deras.
      - **Kosakata:** *concert* = konser · *cancel* = membatalkan · *heavy rain* = hujan deras
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: b18
    tier: B
    type: choice
    style: error
    objective: conditional
    prompt: 'If I [[would have]] [[known]] about the problem, I [[would have]] [[helped]] you.'
    answer: A
    explanation: |
      **Bedah kalimat:** {C: If} {S: I} {X: would have} known {K: about the problem}, {S: I} {V: would have helped} {O: you}.

      *would* tidak dipakai di dalam if-clause. Tipe 3: *If + had + V3*.

      - **Perbaikan:** {C: If} {S: I} {V: had known} {K: about the problem}, {S: I} {V: would have helped} {O: you}.
      - **Arti:** Seandainya aku tahu tentang masalah itu, aku pasti sudah membantumu.
      - **Kosakata:** *know* (V3 *known*) = tahu · *problem* = masalah · *help* = membantu
    source: https://en.wikipedia.org/wiki/English_conditional_sentences
  - id: b19
    tier: B
    type: choice
    style: error
    objective: so-such
    prompt: 'It was [[so]] [[a]] beautiful day [[that]] we [[went]] to the beach.'
    answer: A
    explanation: |
      **Bedah kalimat:** {S: It} {V: was} {O: {X: so} a beautiful day} [{C: that} {S: we} {V: went} {K: to the beach}].

      Ada noun phrase (*a beautiful day*) → pakai **such**, bukan *so*.

      - **Perbaikan:** {S: It} {V: was} {O: such a beautiful day} [{C: that} {S: we} {V: went} {K: to the beach}].
      - **Arti:** Hari itu begitu indah sehingga kami pergi ke pantai.
      - **Kosakata:** *beautiful* = indah · *beach* = pantai
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: b20
    tier: B
    type: choice
    style: error
    objective: avc-type
    prompt: 'The [[students]] studied hard [[so]] [[that]] they [[can]] pass the exam.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The students} {V: studied} {K: hard} {C: so that} {S: they} {X: can} pass the exam.

      Clause utama memakai past (*studied*), jadi modal di clause tujuan juga past: *could*.

      - **Perbaikan:** … {C: so that} {S: they} {V: could pass} {O: the exam}.
      - **Arti:** Para siswa belajar keras supaya mereka bisa lulus ujian.
      - **Kosakata:** *study hard* = belajar keras · *so that* = supaya · *pass* = lulus
    source: https://owl.purdue.edu/owl/general_writing/grammar/verb_tenses/index.html
  - id: b21
    tier: B
    type: choice
    style: error
    objective: avc-type
    prompt: '[[Unless]] you [[do not]] [[hurry]], you [[will]] miss the bus.'
    answer: B
    explanation: |
      **Bedah kalimat:** {C: Unless} {S: you} {X: do not} hurry, {S: you} {V: will miss} {O: the bus}.

      *Unless* sudah bermakna negatif (= *if ... not*). Menambah *do not* membuat maknanya dobel negatif.

      - **Perbaikan:** {C: Unless} {S: you} {V: hurry}, {S: you} {V: will miss} {O: the bus}.
      - **Arti:** Kalau kamu tidak bergegas, kamu akan ketinggalan bus.
      - **Kosakata:** *unless* = kecuali jika, kalau tidak · *hurry* = bergegas · *miss the bus* = ketinggalan bus
    source: https://en.wikipedia.org/wiki/English_conditional_sentences
  - id: b22
    tier: B
    type: choice
    style: error
    objective: so-such
    prompt: 'The [[water]] is [[enough]] [[warm]] to [[swim]] in.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The water} {V: is} {O: {X: enough} warm} {K: to swim in}.

      *enough* harus diletakkan **setelah** adjective: *warm enough*.

      - **Perbaikan:** {S: The water} {V: is} {O: warm enough} {K: to swim in}.
      - **Arti:** Airnya cukup hangat untuk berenang.
      - **Kosakata:** *warm* = hangat · *enough* = cukup · *swim* = berenang
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: b23
    tier: B
    type: choice
    style: error
    objective: reduced
    prompt: '[[While]] [[cooked]] dinner, she [[listened]] to [[the]] radio.'
    answer: B
    explanation: |
      **Bedah kalimat:** {C: While} {X: cooked} dinner, {S: she} {V: listened} {K: to the radio}.

      Bentuk pendek dari *While she was cooking*. Dia **memasak** (aktif) → *cooking*. V3 *cooked* berarti pasif (dimasak).

      - **Perbaikan:** {C: While} {K: cooking dinner}, {S: she} {V: listened} {K: to the radio}.
      - **Arti:** Sambil memasak makan malam, dia mendengarkan radio.
      - **Kosakata:** *cook* = memasak · *dinner* = makan malam · *listen to* = mendengarkan
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: b24
    tier: B
    type: choice
    style: error
    objective: conditional
    prompt: 'If it [[will]] [[rain]] tomorrow, we [[will stay]] [[at]] home.'
    answer: A
    explanation: |
      **Bedah kalimat:** {C: If} {S: it} {X: will} rain {K: tomorrow}, {S: we} {V: will stay} {K: at home}.

      Tipe 1: if-clause memakai **present**, walaupun maknanya masa depan. *will* hanya di clause utama.

      - **Perbaikan:** {C: If} {S: it} {V: rains} {K: tomorrow}, {S: we} {V: will stay} {K: at home}.
      - **Arti:** Jika besok hujan, kami akan tetap di rumah.
      - **Kosakata:** *rain* = hujan · *stay at home* = tetap di rumah
    source: https://en.wikipedia.org/wiki/English_conditional_sentences
  - id: b25
    tier: B
    type: choice
    style: error
    objective: so-such
    prompt: 'He [[was]] [[too]] tired [[that]] he [[could not]] walk any further.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: He} {V: was} {O: {X: too} tired} [{C: that} {S: he} {V: could not walk} {K: any further}].

      *too* tidak berpasangan dengan *that*. Pasangan *that* adalah **so**: *so tired that*. Alternatifnya *too tired to walk*.

      - **Perbaikan:** {S: He} {V: was} {O: so tired} [{C: that} {S: he} {V: could not walk} {K: any further}].
      - **Arti:** Dia begitu lelah sehingga tidak bisa berjalan lebih jauh lagi.
      - **Kosakata:** *tired* = lelah · *any further* = lebih jauh lagi
    source: https://www.ets.org/toefl/itp/test-content.html

  # ---------------------------------------------------------------- Tier C: kalimat panjang & jebakan
  - id: c01
    tier: C
    type: choice
    objective: avc-type
    prompt: ____ the colonial government built railways across Java in the 19th century, travel between cities became much faster.
    choices: ['During', 'Despite', 'Because of', 'After']
    answer: D
    explanation: |
      **Kalimat lengkap:** {C: After} {S: the colonial government} {V: built} {O: railways} {K: across Java in the 19th century}, {S: travel} {K: between cities} {V: became} {O: much faster}.

      Setelah celah ada clause (*the government built*) → connector. Urutan waktu (rel dibangun, **lalu** perjalanan lebih cepat) → *After*.

      - *During*, *Despite*, *Because of* → preposition, tidak bisa diikuti clause.

      - **Arti:** Setelah pemerintah kolonial membangun jalur kereta api di seluruh Jawa pada abad ke-19, perjalanan antarkota menjadi jauh lebih cepat.
      - **Kosakata:** *colonial* = kolonial · *railway* = jalur kereta api · *across* = di seluruh · *travel* = perjalanan
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: c02
    tier: C
    type: choice
    style: error
    objective: conj-vs-prep
    prompt: '[[Although]] [[its]] relatively small population, Singapore [[has]] one of the [[highest]] average incomes in Asia.'
    answer: A
    explanation: |
      **Bedah kalimat:** {X: Although} its relatively small population, {S: Singapore} {V: has} {O: one of the highest average incomes} {K: in Asia}.

      Setelah *Although* hanya ada noun phrase (*its relatively small population*), tanpa verb. Untuk noun, pakai *Despite*.

      - **Perbaikan:** {K: Despite its relatively small population}, {S: Singapore} {V: has} …
      - **Arti:** Meskipun jumlah penduduknya relatif kecil, Singapura memiliki salah satu rata-rata pendapatan tertinggi di Asia.
      - **Kosakata:** *relatively* = relatif · *population* = jumlah penduduk · *average income* = pendapatan rata-rata
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: c03
    tier: C
    type: choice
    objective: conditional
    prompt: Had the volcano erupted at night, the damage ____ much worse.
    choices: ['will be', 'would have been', 'would be', 'had been']
    answer: B
    explanation: |
      **Kalimat lengkap:** {V: Had} {S: the volcano} {V: erupted} {K: at night}, {S: the damage} {V: would have been} {O: much worse}.

      *Had the volcano erupted* = *If the volcano had erupted* → **tipe 3** → *would have + V3*.

      - *will be* → tipe 1. *would be* → tipe 2.
      - *had been* → tidak dipakai di clause utama.

      - **Arti:** Seandainya gunung itu meletus pada malam hari, kerusakannya akan jauh lebih parah.
      - **Kosakata:** *erupt* = meletus · *damage* = kerusakan · *worse* = lebih parah
    source: https://en.wikipedia.org/wiki/English_conditional_sentences
  - id: c04
    tier: C
    type: choice
    objective: so-such
    prompt: The new species of orchid is ____ rare that only a few botanists have ever seen it in the wild.
    choices: ['such', 'so', 'too', 'very']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The new species} {K: of orchid} {V: is} {O: so rare} [{C: that} {S: only a few botanists} {V: have ever seen} {O: it} {K: in the wild}].

      Adjective (*rare*) + *that* + clause → *so*.

      - *such* → butuh noun.
      - *too* / *very* → tidak berpasangan dengan *that*.

      - **Arti:** Spesies anggrek baru itu begitu langka sehingga hanya sedikit ahli botani yang pernah melihatnya di alam liar.
      - **Kosakata:** *species* = spesies · *orchid* = anggrek · *rare* = langka · *botanist* = ahli botani · *in the wild* = di alam liar
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: c05
    tier: C
    type: choice
    style: error
    objective: conditional
    prompt: 'If the [[ice]] in Antarctica [[melted]] completely, global sea levels [[will]] rise by [[about]] 58 meters.'
    answer: C
    explanation: |
      **Bedah kalimat:** {C: If} {S: the ice} {K: in Antarctica} {V: melted} {K: completely}, {S: global sea levels} {X: will} rise {K: by about 58 meters}.

      *melted* (past) di if-clause → **tipe 2** (pengandaian) → clause utama pakai *would*, bukan *will*.

      - **Perbaikan:** … {S: global sea levels} {V: would rise} {K: by about 58 meters}.
      - **Arti:** Seandainya es di Antartika mencair seluruhnya, permukaan laut global akan naik sekitar 58 meter.
      - **Kosakata:** *ice* = es · *melt* = mencair · *completely* = seluruhnya · *sea level* = permukaan laut · *rise* = naik
    source: https://en.wikipedia.org/wiki/English_conditional_sentences
  - id: c06
    tier: C
    type: choice
    objective: reduced
    prompt: Though ____ as a mathematician, she is best known for her novels.
    choices: ['trained', 'training', 'she trained', 'was trained']
    answer: A
    explanation: |
      **Kalimat lengkap:** {C: Though} {K: trained as a mathematician}, {S: she} {V: is} {K: best} {O: known} {K: for her novels}.

      Bentuk pendek dari *Though she was trained*. Dia **dididik / dilatih** (pasif) → V3 *trained*.

      - *training* → aktif (dia melatih orang lain).
      - *she trained* → maknanya aktif, dan bukan bentuk pendek.
      - *was trained* → verb tanpa subject.

      - **Arti:** Meskipun berlatar belakang pendidikan matematika, dia paling dikenal karena novel-novelnya.
      - **Kosakata:** *though* = meskipun · *be trained as* = dididik sebagai · *mathematician* = ahli matematika · *best known for* = paling dikenal karena
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: c07
    tier: C
    type: choice
    style: error
    objective: conj-vs-prep
    prompt: 'The [[expedition]] was postponed [[because of]] the weather [[was]] [[too]] dangerous.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The expedition} {V: was postponed} {X: because of} {S: the weather} {V: was} {O: too dangerous}.

      Setelah *because of* ada clause (*the weather was*). Untuk clause, pakai *because*.

      - **Perbaikan:** {S: The expedition} {V: was postponed} {C: because} {S: the weather} {V: was} {O: too dangerous}.
      - **Arti:** Ekspedisi itu ditunda karena cuacanya terlalu berbahaya.
      - **Kosakata:** *expedition* = ekspedisi · *postpone* = menunda · *dangerous* = berbahaya
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: c08
    tier: C
    type: choice
    objective: avc-type
    prompt: The researchers repeated the experiment several times ____ of their results.
    choices: ['such that they sure', 'in order to sure', 'for to be sure', 'so that they could be sure']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The researchers} {V: repeated} {O: the experiment} {K: several times} {C: so that} {S: they} {V: could be} {O: sure} {K: of their results}.

      Tujuan + clause → *so that* + S + modal + V. *sure* adalah adjective, jadi perlu *be*.

      - *such that they sure* / *in order to sure* → tidak ada verb *be*.
      - *for to be sure* → bentuk yang tidak ada.

      - **Arti:** Para peneliti mengulang eksperimen beberapa kali supaya mereka bisa yakin dengan hasilnya.
      - **Kosakata:** *repeat* = mengulang · *experiment* = eksperimen · *be sure of* = yakin akan · *result* = hasil
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: c09
    tier: C
    type: choice
    style: error
    objective: conditional
    prompt: '[[Should]] you [[need]] any help, please [[contacting]] the [[front desk]].'
    answer: C
    explanation: |
      **Bedah kalimat:** {V: Should} {S: you} {V: need} {O: any help}, please {X: contacting} the front desk.

      *Should you need* = inversi dari *If you should need* (jika Anda memerlukan). Itu benar. Clause utamanya kalimat perintah, jadi verb-nya V1: *contact*.

      - **Perbaikan:** … please {V: contact} {O: the front desk}.
      - **Arti:** Jika Anda memerlukan bantuan, silakan hubungi meja resepsionis.
      - **Kosakata:** *need* = memerlukan · *contact* = menghubungi · *front desk* = meja resepsionis
    source: https://en.wikipedia.org/wiki/English_conditional_sentences
  - id: c10
    tier: C
    type: choice
    objective: so-such
    prompt: The mountain is ____ for inexperienced climbers to reach the summit safely.
    choices: ['so steep', 'enough steep', 'such steep', 'too steep']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The mountain} {V: is} {O: too steep} {K: for inexperienced climbers to reach the summit safely}.

      Pola **too + adj + (for someone) + to V** = terlalu ... untuk (seseorang) ...

      - *so steep* → butuh *that* + clause.
      - *enough steep* → *enough* harus di belakang adjective, dan maknanya terbalik.
      - *such steep* → *such* butuh noun.

      - **Arti:** Gunung itu terlalu curam bagi pendaki yang belum berpengalaman untuk mencapai puncak dengan selamat.
      - **Kosakata:** *steep* = curam · *inexperienced* = belum berpengalaman · *climber* = pendaki · *summit* = puncak · *safely* = dengan selamat
    source: https://www.ets.org/toefl/itp/test-content.html
  - id: c11
    tier: C
    type: choice
    style: error
    objective: reduced
    prompt: '[[While]] [[driving]] to work this morning, [[my phone]] [[rang]] several times.'
    answer: C
    explanation: |
      **Bedah kalimat:** {C: While} {K: driving to work this morning}, {X: my phone} {V: rang} {K: several times}.

      Bentuk pendek *While driving* mengambil pelakunya dari subject utama. Subject-nya *my phone*, padahal ponsel tidak bisa menyetir (dangling modifier). Subject harus orang yang menyetir.

      - **Perbaikan:** {C: While} {S: I} {V: was driving} {K: to work this morning}, {S: my phone} {V: rang} {K: several times}.
      - **Arti:** Saat aku menyetir ke tempat kerja pagi ini, ponselku berdering beberapa kali.
      - **Kosakata:** *drive to work* = menyetir ke tempat kerja · *ring* (V2 *rang*) = berdering · *several times* = beberapa kali
    source: https://owl.purdue.edu/owl/general_writing/mechanics/dangling_modifiers_and_how_to_correct_them.html
  - id: c12
    tier: C
    type: choice
    objective: conditional
    prompt: ____ the population continues to grow at its current rate, the city will need two new hospitals by 2030.
    choices: ['If', 'Despite', 'Unless that', 'In case of']
    answer: A
    explanation: |
      **Kalimat lengkap:** {C: If} {S: the population} {V: continues} {O: to grow} {K: at its current rate}, {S: the city} {V: will need} {O: two new hospitals} {K: by 2030}.

      Clause + makna syarat yang mungkin terjadi (tipe 1: present + *will*) → *If*.

      - *Despite* / *In case of* → preposition.
      - *Unless that* → *unless* tidak diikuti *that*.

      - **Arti:** Jika jumlah penduduk terus bertambah dengan laju seperti sekarang, kota itu akan membutuhkan dua rumah sakit baru pada tahun 2030.
      - **Kosakata:** *continue* = terus · *current rate* = laju saat ini · *hospital* = rumah sakit · *by 2030* = paling lambat tahun 2030
    source: https://en.wikipedia.org/wiki/English_conditional_sentences

---

# Adverb Clause & Conditional

**Adverb clause** adalah clause yang berfungsi sebagai **keterangan**: kapan, kenapa, meskipun apa,
untuk apa, dengan syarat apa. Ia selalu diawali connector, dan tidak bisa berdiri sendiri tanpa clause
utama.

```text
[Connector + S + V],  S + V          When I arrived, the train had left.
S + V  [connector + S + V]           The train had left when I arrived.
```

Koma dipakai kalau adverb clause ada **di depan**.

| Label | Di modul ini dipakai untuk |
|---|---|
| {S: S} | Subject |
| {V: V} | Verb |
| {O: O} | Object / pelengkap |
| {C: C} | Connector adverb clause: *because, although, when, if, so that...* |
| {K: K} | Keterangan, termasuk preposition + noun (*because of the rain*) |
| {X: X} | Bagian yang salah |

## Di BEPT muncul seperti ini

**Structure:**

> ____ its small size, the hummingbird can fly backward.
>
> (A) Although · (B) Even though · (C) Because · (D) Despite

{K: Despite its small size}, {S: the hummingbird} {V: can fly} {K: backward}.

Setelah celah hanya ada **noun phrase**, tanpa verb. Connector (*although, even though, because*)
butuh S + V, jadi jawabannya preposition **(D) Despite**.

*Arti: Meskipun ukurannya kecil, burung kolibri bisa terbang mundur.*

**Written Expression:**

> If I *would have* (A) *known* (B) about the problem, I *would have* (C) *helped* (D) you.

{C: If} {S: I} {X: would have} known ..., {S: I} {V: would have helped} {O: you}.

*would* tidak boleh di dalam if-clause. Tipe 3: *If I **had known***. Jawabannya **(A)**.

*Arti: Seandainya aku tahu tentang masalah itu, aku pasti sudah membantumu.*

## Jenis connector

| Makna | Connector (+ S + V) | Arti |
|---|---|---|
| Waktu | when, while, as, before, after, since, until, as soon as, by the time | ketika, selagi, sebelum, sesudah, sejak, sampai, segera setelah, menjelang |
| Sebab | because, since, as, now that | karena, karena sekarang |
| Pertentangan | although, though, even though, while, whereas | meskipun, sedangkan |
| Syarat | if, unless, provided that, in case, as long as | jika, kecuali jika, asalkan, kalau-kalau, selama |
| Tujuan | so that, in order that | supaya |
| Akibat | so ... that, such ... that | begitu ... sehingga |

## Connector atau preposition?

Ini jebakan nomor satu di modul ini. Artinya sama, polanya beda:

| Makna | Connector + **S + V** | Preposition + **noun / V-ing** |
|---|---|---|
| karena | **because** it rained | **because of / due to** the rain |
| meskipun | **although** it rained | **despite / in spite of** the rain |
| selama / ketika | **while** we were flying | **during** the flight |

> [!TIP]
> Lihat **setelah celah**: ada verb? → connector. Hanya noun? → preposition.
> Ini cara tercepat untuk menggugurkan dua pilihan sekaligus.

## so / such / too / enough

| Pola | Contoh | Arti |
|---|---|---|
| **so** + adj/adv + that | The coffee was **so hot that** I couldn't drink it. | begitu panas sehingga |
| **such** (a) + adj + noun + that | It was **such a good movie that** we watched it twice. | begitu bagus sehingga |
| **too** + adj + to V | He is **too young to drive**. | terlalu muda untuk |
| adj + **enough** + to V | The room is **big enough** for twenty people. | cukup besar |

| ❌ Salah | ✅ Benar |
|---|---|
| {X: so} a beautiful day that ... | such a beautiful day that ... |
| {X: too} tired that he fell asleep | so tired that he fell asleep |
| {X: enough warm} to swim | warm enough to swim |

## Conditional (if)

| Tipe | Makna | If-clause | Clause utama | Contoh |
|---|---|---|---|---|
| 1 | mungkin terjadi | present | will + V1 | If it **rains**, we **will stay** home. |
| 2 | khayalan sekarang | past (*be* → **were**) | would + V1 | If I **were** rich, I **would travel**. |
| 3 | penyesalan masa lalu | had + V3 | would have + V3 | If she **had studied**, she **would have passed**. |

*Arti: Jika hujan, kami akan di rumah · Seandainya aku kaya, aku akan bepergian · Seandainya dia
belajar, dia pasti lulus.*

> [!WARNING]
> **will / would tidak pernah masuk ke if-clause.**
> ❌ *If it **will** rain* → ✅ *If it **rains*** · ❌ *If I **would have** known* → ✅ *If I **had** known*

**unless** = *if ... not*. Jangan ditambah *not* lagi:
❌ *Unless you **do not** hurry* → ✅ *Unless you hurry* (kalau kamu tidak bergegas).

**Inversi:** *if* dibuang, auxiliary pindah ke depan subject. Ini sering keluar di soal Structure:

| Biasa | Inversi |
|---|---|
| If I **had** known, ... | **Had I** known, ... |
| If I **were** you, ... | **Were I** you, ... |
| If you **should** need help, ... | **Should you** need help, ... |

## Bentuk pendek

Kalau subject adverb clause **sama** dengan subject utama, *subject + be* boleh dibuang:

| Lengkap | Pendek |
|---|---|
| While **she was** walking home, she saw ... | While **walking** home, she saw ... |
| Although **they were** tired, the runners ... | Although **tired**, the runners ... |
| When **it is** maintained properly, the panel ... | When **maintained** properly, the panel ... |

> [!WARNING]
> Subject clause utama harus **pelaku** bentuk pendek itu.
> ❌ *While driving to work, **my phone** rang.* (ponsel tidak menyetir)
> ✅ *While driving to work, **I** heard my phone ring.*

## Alur mengerjakan soal

```mermaid
flowchart TD
  A["Celah di depan / tengah kalimat"] --> B{"Setelah celah ada S + V?"}
  B -->|ya| C["Pilih connector: cocokkan maknanya"]
  B -->|hanya noun| D["Pilih preposition: because of, despite, during"]
  B -->|V-ing / V3 / adj| E["Bentuk pendek: when / while / although + ..."]
  C --> F{"Ada if / had / were / should?"}
  F -->|ya| G["Cocokkan tipe conditional"]
```

## Ringkasan satu layar

| Cek | Aturan |
|---|---|
| Connector vs preposition | because / although / while + S + V · because of / despite / during + noun |
| so / such | so + adj + that · such (a) + adj + noun + that |
| too / enough | too + adj + to V · adj + enough |
| Tipe 1 | If + present, will + V1 |
| Tipe 2 | If + past (were), would + V1 |
| Tipe 3 | If + had V3, would have + V3 |
| Inversi | Had I known · Were I · Should you |
| unless | = if not; jangan ditambah *not* |
| Bentuk pendek | subject harus sama dengan subject utama |

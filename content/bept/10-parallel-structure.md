---
format: 1
id: bept-parallel
course:
  slug: bept
  title: BEPT
  description: Persiapan Brawijaya English Proficiency Test (format TOEFL ITP) — Structure & Written Expression, Reading, Listening.
title: Parallel Structure
summary: 'Bagian yang dihubungkan and / but / or / both...and / than harus sama bentuknya: noun dengan noun, V-ing dengan V-ing, adjective dengan adjective, clause dengan clause.'
order: 10
version: 1
status: draft
updated: '2026-12-08'
quiz:
  A: 15
  B: 10
  C: 7
objectives:
  - id: series
    text: 'Daftar tiga hal atau lebih (A, B, and C) memakai bentuk yang sama'
  - id: word-form
    text: 'Bentuk kata sejajar: noun–noun, adjective–adjective, adverb–adverb'
  - id: verb-form
    text: 'Bentuk verb sejajar: V-ing–V-ing, to V–to V, tense dan voice sama'
  - id: paired
    text: 'Setelah both...and, either...or, neither...nor, not only...but also, bentuknya sama'
  - id: comparison
    text: 'Perbandingan dengan than / as membandingkan hal yang sejenis (that of, those of)'
sources:
  - title: ETS — TOEFL ITP Test Content (Structure and Written Expression)
    url: https://www.ets.org/toefl/itp/test-content.html
  - title: Purdue OWL — Parallel Structure
    url: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - title: Purdue OWL — Parts of Speech Overview
    url: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - title: Wikipedia — Parallelism (grammar)
    url: https://en.wikipedia.org/wiki/Parallelism_(grammar)
questions:
  # ---------------------------------------------------------------- Tier A: mengenali pola
  - id: a01
    tier: A
    type: choice
    objective: verb-form
    prompt: She likes swimming, hiking, and ____.
    choices: ['cycling', 'to cycle']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: She} {V: likes} {O: swimming, hiking, and cycling}.

      Dua item pertama V-ing (*swimming, hiking*), jadi item ketiga juga V-ing: *cycling*.

      - *to cycle* → bentuknya beda (to V), merusak kesejajaran.

      - **Arti:** Dia suka berenang, mendaki, dan bersepeda.
      - **Kosakata:** *swim* = berenang · *hike* = mendaki · *cycle* = bersepeda
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: a02
    tier: A
    type: choice
    objective: word-form
    prompt: The new manager is smart, friendly, and ____.
    choices: ['honesty', 'honest']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The new manager} {V: is} {O: smart, friendly, and honest}.

      *smart* dan *friendly* adalah adjective, jadi pasangannya adjective: *honest*.

      - *honesty* → noun (kejujuran).

      - **Arti:** Manajer baru itu cerdas, ramah, dan jujur.
      - **Kosakata:** *smart* = cerdas · *friendly* = ramah · *honest* = jujur · *honesty* = kejujuran
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: a03
    tier: A
    type: choice
    objective: verb-form
    prompt: My plan is to finish the report and ____ it to my boss.
    choices: ['send', 'sending']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: My plan} {V: is} {O: to finish the report and (to) send it to my boss}.

      *to finish ... and (to) send*. *to* kedua boleh dihilangkan, tapi verb-nya tetap V1: *send*.

      - *sending* → V-ing, tidak sejajar dengan *to finish*.

      - **Arti:** Rencanaku adalah menyelesaikan laporan dan mengirimkannya ke atasanku.
      - **Kosakata:** *plan* = rencana · *finish* = menyelesaikan · *send* = mengirim · *boss* = atasan
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: a04
    tier: A
    type: choice
    objective: word-form
    prompt: He spoke slowly and ____.
    choices: ['clear', 'clearly']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: He} {V: spoke} {K: slowly and clearly}.

      *slowly* adalah adverb (menjelaskan cara berbicara), jadi pasangannya adverb: *clearly*.

      - *clear* → adjective.

      - **Arti:** Dia berbicara dengan pelan dan jelas.
      - **Kosakata:** *speak* (V2 *spoke*) = berbicara · *slowly* = pelan · *clearly* = dengan jelas
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: a05
    tier: A
    type: choice
    objective: series
    prompt: The course teaches students how to read, write, and ____ in English.
    choices: ['speaking', 'to speaking', 'speak', 'spoken']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The course} {V: teaches} {O: students} {O: how to read, write, and speak} {K: in English}.

      *to read, write, and speak*. Satu *to* di depan berlaku untuk ketiga verb, jadi semuanya V1.

      - *speaking* / *to speaking* / *spoken* → bentuk beda.

      - **Arti:** Kursus itu mengajari siswa cara membaca, menulis, dan berbicara dalam bahasa Inggris.
      - **Kosakata:** *course* = kursus · *teach* = mengajari · *read* = membaca · *write* = menulis · *speak* = berbicara
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: a06
    tier: A
    type: choice
    objective: paired
    prompt: She is both talented and ____.
    choices: ['she works hard', 'work hard', 'hard work', 'hardworking']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: She} {V: is} {O: both talented and hardworking}.

      Setelah *both* ada adjective (*talented*), jadi setelah *and* juga adjective: *hardworking*.

      - *she works hard* → clause.
      - *work hard* → verb.
      - *hard work* → noun.

      - **Arti:** Dia berbakat sekaligus pekerja keras.
      - **Kosakata:** *both ... and* = baik ... maupun · *talented* = berbakat · *hardworking* = pekerja keras
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: a07
    tier: A
    type: choice
    objective: paired
    prompt: You can either call me ____ me an email.
    choices: ['and send', 'or sending', 'or send', 'nor send']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: You} {V: can either call} {O: me} or {V: send} {O: me} {O: an email}.

      Pasangan *either* adalah *or*. Setelah *either* ada V1 (*call*), jadi setelah *or* juga V1: *send*.

      - *and send* / *nor send* → pasangannya salah.
      - *or sending* → V-ing, tidak sejajar.

      - **Arti:** Kamu bisa meneleponku atau mengirimiku email.
      - **Kosakata:** *either ... or* = atau ... atau · *call* = menelepon · *send* = mengirim
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: a08
    tier: A
    type: choice
    objective: comparison
    prompt: The climate of Malang is cooler than ____.
    choices: ['Surabaya', 'in Surabaya', 'Surabaya is', 'that of Surabaya']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The climate of Malang} {V: is} {O: cooler} {K: than that of Surabaya}.

      Yang dibandingkan adalah **iklim** dengan **iklim**, bukan iklim dengan kota. *that of Surabaya* = *the climate of Surabaya*.

      - *Surabaya* → membandingkan iklim dengan kota.
      - *in Surabaya* → tidak ada noun pembanding.
      - *Surabaya is* → tetap membandingkan dengan kota.

      - **Arti:** Iklim Malang lebih sejuk daripada iklim Surabaya.
      - **Kosakata:** *climate* = iklim · *cooler* = lebih sejuk · *that of* = milik / yang di
    source: https://en.wikipedia.org/wiki/Parallelism_(grammar)
  - id: a09
    tier: A
    type: choice
    objective: series
    prompt: 'Diagnosis kalimat ini: *We need eggs, flour, and to buy sugar.*'
    choices: ['Tidak sejajar: item ketiga harus noun (sugar)', 'Sudah benar', 'Kurang verb', 'Kurang subject']
    answer: A
    explanation: |
      **Bedah kalimat:** {S: We} {V: need} {O: eggs, flour, and {X: to buy sugar}}.

      Dua item pertama noun (*eggs, flour*), sedangkan item ketiga frasa verb. Harusnya noun saja.

      - **Perbaikan:** {S: We} {V: need} {O: eggs, flour, and sugar}.
      - **Arti:** Kami butuh telur, tepung, dan gula.
      - **Kosakata:** *egg* = telur · *flour* = tepung · *sugar* = gula
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: a10
    tier: A
    type: choice
    objective: paired
    prompt: He is not only a doctor but also ____.
    choices: ['he writes', 'a writer', 'writing', 'to write']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: He} {V: is} {O: not only a doctor but also a writer}.

      Setelah *not only* ada noun (*a doctor*), jadi setelah *but also* juga noun: *a writer*.

      - *he writes* → clause. *writing* / *to write* → verb.

      - **Arti:** Dia bukan hanya seorang dokter, tetapi juga seorang penulis.
      - **Kosakata:** *not only ... but also* = bukan hanya ... tetapi juga · *writer* = penulis
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: a11
    tier: A
    type: choice
    objective: word-form
    prompt: The hotel is famous for its comfort, cleanliness, and ____.
    choices: ['safe', 'safely', 'safety', 'it is safe']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The hotel} {V: is} {O: famous} {K: for its comfort, cleanliness, and safety}.

      *comfort* dan *cleanliness* adalah noun, jadi pasangannya noun: *safety*.

      - *safe* → adjective. *safely* → adverb. *it is safe* → clause.

      - **Arti:** Hotel itu terkenal dengan kenyamanan, kebersihan, dan keamanannya.
      - **Kosakata:** *comfort* = kenyamanan · *cleanliness* = kebersihan · *safety* = keamanan
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: a12
    tier: A
    type: choice
    objective: verb-form
    prompt: Yesterday I cleaned my room, washed the dishes, and ____ the plants.
    choices: ['water', 'watering', 'to water', 'watered']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: Yesterday} {S: I} {V: cleaned} {O: my room}, {V: washed} {O: the dishes}, and {V: watered} {O: the plants}.

      Tiga verb dengan subject sama (*I*). *cleaned, washed* → V2, jadi verb ketiga juga V2: *watered*.

      - *water* → present. *watering* / *to water* → bukan verb utama.

      - **Arti:** Kemarin aku membersihkan kamar, mencuci piring, dan menyiram tanaman.
      - **Kosakata:** *clean* = membersihkan · *wash the dishes* = mencuci piring · *water* = menyiram · *plant* = tanaman
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: a13
    tier: A
    type: choice
    objective: paired
    prompt: Neither the teacher ____ the students knew the answer.
    choices: ['nor', 'or', 'and', 'but']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Neither the teacher nor the students} {V: knew} {O: the answer}.

      Pasangan tetap: **neither ... nor**. Kedua sisinya sama-sama noun phrase (*the teacher* / *the students*).

      - *or* → pasangan *either*. *and* → pasangan *both*. *but* → pasangan *not only*.

      - **Arti:** Baik guru maupun para siswa tidak tahu jawabannya.
      - **Kosakata:** *neither ... nor* = baik ... maupun ... tidak · *know* (V2 *knew*) = tahu
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: a14
    tier: A
    type: choice
    objective: comparison
    prompt: Reading a book is more relaxing than ____ TV.
    choices: ['to watch', 'watching', 'watch', 'watched']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: Reading a book} {V: is} {O: more relaxing} {K: than watching TV}.

      Subject-nya gerund (*Reading*), jadi pembandingnya juga gerund: *watching*.

      - *to watch* → secara arti benar, tapi tidak sejajar dengan *Reading*.
      - *watch* / *watched* → tidak bisa jadi pembanding.

      - **Arti:** Membaca buku lebih menenangkan daripada menonton TV.
      - **Kosakata:** *relaxing* = menenangkan · *than* = daripada · *watch* = menonton
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: a15
    tier: A
    type: choice
    objective: series
    prompt: Kata penghubung mana yang menandakan bahwa bagian sebelum dan sesudahnya harus **sejajar**?
    choices: ['because', 'although', 'and', 'when']
    answer: C
    explanation: |
      *and, but, or* (coordinating conjunction) dan pasangan seperti *both ... and*, *either ... or* menghubungkan dua hal yang **setara**, jadi bentuknya harus sama.

      - {S: She} {V: sings} and {V: dances}. → verb + verb.

      *because, although, when* membuka adverb clause, yang bukan bagian sejajar.

      - **Arti:** Dia bernyanyi dan menari.
      - **Kosakata:** *sing* = bernyanyi · *dance* = menari
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: a16
    tier: A
    type: choice
    objective: verb-form
    prompt: The thief was caught and ____ to the police station.
    choices: ['takes', 'taking', 'took', 'taken']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The thief} {V: was caught and taken} {K: to the police station}.

      *was caught and (was) taken*. Keduanya pasif, jadi *was* berlaku untuk dua V3 sekaligus.

      - *took* → aktif (pencuri yang membawa).
      - *takes* / *taking* → bentuk beda.

      - **Arti:** Pencuri itu ditangkap dan dibawa ke kantor polisi.
      - **Kosakata:** *thief* = pencuri · *catch* (V3 *caught*) = menangkap · *take* (V3 *taken*) = membawa · *police station* = kantor polisi
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: a17
    tier: A
    type: choice
    objective: word-form
    prompt: 'Diagnosis kalimat ini: *The job requires patience, creativity, and careful.*'
    choices: ['Tidak sejajar: careful harus menjadi care', 'Sudah benar', 'Kurang subject', 'Kurang object']
    answer: A
    explanation: |
      **Bedah kalimat:** {S: The job} {V: requires} {O: patience, creativity, and {X: careful}}.

      *patience* dan *creativity* adalah noun, sedangkan *careful* adjective. Ganti dengan noun-nya: *care* (kehati-hatian).

      - **Perbaikan:** {S: The job} {V: requires} {O: patience, creativity, and care}.
      - **Arti:** Pekerjaan itu membutuhkan kesabaran, kreativitas, dan kehati-hatian.
      - **Kosakata:** *require* = membutuhkan · *patience* = kesabaran · *creativity* = kreativitas · *care* = kehati-hatian · *careful* = hati-hati
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: a18
    tier: A
    type: choice
    objective: comparison
    prompt: My phone is cheaper than ____.
    choices: ['you', 'yours', 'your', 'you are']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: My phone} {V: is} {O: cheaper} {K: than yours}.

      Ponsel dibandingkan dengan ponsel. *yours* = *your phone*.

      - *you* / *you are* → membandingkan ponsel dengan orang.
      - *your* → harus diikuti noun.

      - **Arti:** Ponselku lebih murah daripada ponselmu.
      - **Kosakata:** *cheaper* = lebih murah · *yours* = milikmu
    source: https://en.wikipedia.org/wiki/Parallelism_(grammar)
  - id: a19
    tier: A
    type: choice
    objective: series
    prompt: 'Item mana yang **merusak** kesejajaran? *running, jumping, to swim, climbing*'
    choices: ['running', 'jumping', 'to swim', 'climbing']
    answer: C
    explanation: |
      Tiga item berbentuk V-ing, hanya *to swim* yang berbentuk to V. Perbaikannya: *swimming*.

      - {S: The kids} {V: enjoy} {O: running, jumping, swimming, and climbing}.

      - **Arti:** Anak-anak itu senang berlari, melompat, berenang, dan memanjat.
      - **Kosakata:** *run* = berlari · *jump* = melompat · *swim* = berenang · *climb* = memanjat
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: a20
    tier: A
    type: choice
    objective: paired
    prompt: 'Diagnosis kalimat ini: *She wants either to study medicine or law.*'
    choices: ['Sudah benar', 'Kurang verb', 'Kurang subject', 'Tidak sejajar: to study ada di dalam either...or']
    answer: D
    explanation: |
      **Bedah kalimat:** {S: She} {V: wants} {O: either {X: to study medicine} or law}.

      Setelah *either* ada frasa verb (*to study medicine*), tapi setelah *or* hanya noun (*law*). Pindahkan *either* supaya kedua sisinya sama-sama noun.

      - **Perbaikan:** {S: She} {V: wants} {O: to study either medicine or law}.
      - **Arti:** Dia ingin kuliah kedokteran atau hukum.
      - **Kosakata:** *medicine* = kedokteran · *law* = hukum · *either ... or* = antara ... atau
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html

  # ---------------------------------------------------------------- Tier B: format BEPT
  - id: b01
    tier: B
    type: choice
    objective: series
    prompt: Bamboo is used for building houses, making furniture, and ____.
    choices: ['to produce paper', 'paper is produced', 'producing paper', 'production of paper']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: Bamboo} {V: is used} {K: for building houses, making furniture, and producing paper}.

      Setelah *for* ada dua V-ing (*building, making*), jadi item ketiga juga V-ing: *producing paper*.

      - *to produce paper* → to V. *paper is produced* → clause. *production of paper* → noun phrase.

      - **Arti:** Bambu digunakan untuk membangun rumah, membuat perabot, dan memproduksi kertas.
      - **Kosakata:** *bamboo* = bambu · *furniture* = perabot · *produce* = memproduksi · *paper* = kertas
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: b02
    tier: B
    type: choice
    objective: word-form
    prompt: The Javanese gamelan is known for its rich, complex, and ____ sound.
    choices: ['harmonious', 'harmony', 'harmonize', 'harmoniously']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The Javanese gamelan} {V: is known} {K: for its rich, complex, and harmonious sound}.

      Tiga kata menjelaskan noun *sound*: *rich, complex* adalah adjective, jadi item ketiga juga adjective: *harmonious*.

      - *harmony* → noun. *harmonize* → verb. *harmoniously* → adverb.

      - **Arti:** Gamelan Jawa dikenal karena bunyinya yang kaya, rumit, dan harmonis.
      - **Kosakata:** *rich* = kaya · *complex* = rumit · *harmonious* = harmonis · *sound* = bunyi
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: b03
    tier: B
    type: choice
    objective: paired
    prompt: The scholarship is open both to undergraduate students and ____.
    choices: ['graduate students', 'graduate students can apply', 'for graduate students', 'to graduate students']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The scholarship} {V: is} {O: open} {K: both to undergraduate students and to graduate students}.

      Setelah *both* ada **preposition + noun** (*to undergraduate students*), jadi setelah *and* juga: *to graduate students*.

      - *graduate students* → hanya noun, tanpa *to*.
      - *... can apply* → clause.
      - *for graduate students* → preposition-nya beda.

      - **Arti:** Beasiswa itu terbuka baik untuk mahasiswa S1 maupun untuk mahasiswa pascasarjana.
      - **Kosakata:** *scholarship* = beasiswa · *undergraduate* = S1 · *graduate student* = mahasiswa pascasarjana
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: b04
    tier: B
    type: choice
    objective: comparison
    prompt: The population of Jakarta is larger than ____.
    choices: ['Bandung', 'that of Bandung', 'in Bandung', 'Bandung has']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The population of Jakarta} {V: is} {O: larger} {K: than that of Bandung}.

      Bandingkan **jumlah penduduk** dengan **jumlah penduduk**: *that of Bandung* = *the population of Bandung*.

      - *Bandung* / *Bandung has* → membandingkan penduduk dengan kota.
      - *in Bandung* → tidak ada noun pembanding.

      - **Arti:** Jumlah penduduk Jakarta lebih besar daripada jumlah penduduk Bandung.
      - **Kosakata:** *population* = jumlah penduduk · *larger* = lebih besar
    source: https://en.wikipedia.org/wiki/Parallelism_(grammar)
  - id: b05
    tier: B
    type: choice
    objective: verb-form
    prompt: The researchers collected samples, analyzed them in the lab, and ____.
    choices: ['the results were published', 'publishing the results', 'to publish the results', 'published the results']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The researchers} {V: collected} {O: samples}, {V: analyzed} {O: them} {K: in the lab}, and {V: published} {O: the results}.

      Tiga verb dengan subject yang sama, semuanya V2 aktif: *collected, analyzed, published*.

      - *the results were published* → clause pasif dengan subject baru.
      - *publishing* / *to publish* → bukan verb utama.

      - **Arti:** Para peneliti mengumpulkan sampel, menganalisisnya di laboratorium, dan menerbitkan hasilnya.
      - **Kosakata:** *collect* = mengumpulkan · *sample* = sampel · *analyze* = menganalisis · *publish* = menerbitkan
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: b06
    tier: B
    type: choice
    objective: paired
    prompt: Not only ____ cheaper, but it is also healthier.
    choices: ['is cooking at home', 'cooking at home is', 'to cook at home', 'cooking at home']
    answer: A
    explanation: |
      **Kalimat lengkap:** {C: Not only} {V: is} {S: cooking at home} {O: cheaper}, {C: but} {S: it} {V: is} {K: also} {O: healthier}.

      *Not only* di awal kalimat → inversi: *is cooking at home*. Kedua sisinya sama-sama clause (*is ... cheaper* / *it is ... healthier*).

      - *cooking at home is* → tidak dibalik.
      - *to cook at home* / *cooking at home* → tanpa verb.

      - **Arti:** Memasak di rumah tidak hanya lebih murah, tetapi juga lebih sehat.
      - **Kosakata:** *cook* = memasak · *cheaper* = lebih murah · *healthier* = lebih sehat
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: b07
    tier: B
    type: choice
    objective: series
    prompt: A good leader listens carefully, decides quickly, and ____.
    choices: ['with fairness', 'fair', 'acts fairly', 'acting fair']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: A good leader} {V: listens} {K: carefully}, {V: decides} {K: quickly}, and {V: acts} {K: fairly}.

      Polanya **verb + adverb**: *listens carefully, decides quickly, acts fairly*.

      - *with fairness* / *fair* → tidak ada verb.
      - *acting fair* → V-ing + adjective.

      - **Arti:** Pemimpin yang baik mendengarkan dengan saksama, memutuskan dengan cepat, dan bertindak dengan adil.
      - **Kosakata:** *leader* = pemimpin · *carefully* = dengan saksama · *decide* = memutuskan · *act* = bertindak · *fairly* = dengan adil
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: b08
    tier: B
    type: choice
    objective: verb-form
    prompt: Students are expected to attend all classes, submit assignments on time, and ____.
    choices: ['participating in discussions', 'participate in discussions', 'they participate in discussions', 'participation in discussions']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: Students} {V: are expected} {O: to attend all classes, (to) submit assignments on time, and (to) participate in discussions}.

      Satu *to* untuk tiga verb: *attend, submit, participate* → semuanya V1.

      - *participating* → V-ing. *they participate* → clause. *participation* → noun.

      - **Arti:** Mahasiswa diharapkan menghadiri semua kelas, mengumpulkan tugas tepat waktu, dan berpartisipasi dalam diskusi.
      - **Kosakata:** *be expected to* = diharapkan · *attend* = menghadiri · *submit* = mengumpulkan · *assignment* = tugas · *participate* = berpartisipasi
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: b09
    tier: B
    type: choice
    objective: comparison
    prompt: The salaries of nurses are often lower than ____.
    choices: ['doctors', 'doctors are', 'of doctors', 'those of doctors']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The salaries of nurses} {V: are} {K: often} {O: lower} {K: than those of doctors}.

      Gaji dibandingkan dengan gaji. Noun-nya jamak (*salaries*), jadi pakai **those of**.

      - *doctors* / *doctors are* → membandingkan gaji dengan orang.
      - *of doctors* → tidak ada noun pembanding.

      - **Arti:** Gaji perawat sering kali lebih rendah daripada gaji dokter.
      - **Kosakata:** *salary* = gaji · *nurse* = perawat · *lower* = lebih rendah · *those of* = milik (jamak)
    source: https://en.wikipedia.org/wiki/Parallelism_(grammar)
  - id: b10
    tier: B
    type: choice
    objective: paired
    prompt: The museum is open either on Saturday ____.
    choices: ['or on Sunday', 'or Sunday it is open', 'nor on Sunday', 'and Sunday']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The museum} {V: is} {O: open} {K: either on Saturday or on Sunday}.

      *either* berpasangan dengan *or*. Sisi pertama **preposition + noun** (*on Saturday*), jadi sisi kedua juga: *on Sunday*.

      - *or Sunday it is open* → clause.
      - *nor* / *and* → pasangannya salah.

      - **Arti:** Museum itu buka pada hari Sabtu atau hari Minggu.
      - **Kosakata:** *either ... or* = atau ... atau · *Saturday* = Sabtu · *Sunday* = Minggu
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: b11
    tier: B
    type: choice
    objective: word-form
    prompt: Coral reefs provide food, shelter, and ____ for many marine species.
    choices: ['protect', 'protective', 'protection', 'protecting them']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: Coral reefs} {V: provide} {O: food, shelter, and protection} {K: for many marine species}.

      *food* dan *shelter* adalah noun, jadi item ketiga juga noun: *protection*.

      - *protect* → verb. *protective* → adjective. *protecting them* → frasa V-ing.

      - **Arti:** Terumbu karang menyediakan makanan, tempat berlindung, dan perlindungan bagi banyak spesies laut.
      - **Kosakata:** *coral reef* = terumbu karang · *provide* = menyediakan · *shelter* = tempat berlindung · *protection* = perlindungan · *marine* = laut
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: b12
    tier: B
    type: choice
    objective: verb-form
    prompt: The professor asked us to read chapter five and ____ a summary.
    choices: ['writing', 'wrote', 'written', 'write']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The professor} {V: asked} {O: us} {O: to read chapter five and (to) write a summary}.

      *to read ... and (to) write*. Keduanya V1 setelah satu *to*.

      - *writing* → V-ing.
      - *wrote* → sejajar dengan *asked*, artinya jadi profesor yang menulis.
      - *written* → V3.

      - **Arti:** Profesor meminta kami membaca bab lima dan menulis ringkasan.
      - **Kosakata:** *ask someone to* = meminta seseorang · *chapter* = bab · *summary* = ringkasan
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: b13
    tier: B
    type: choice
    objective: series
    prompt: The tour includes a visit to the palace, a boat ride on the river, and ____.
    choices: ['eat lunch at a local restaurant', 'lunch at a local restaurant', 'to have lunch at a local restaurant', 'lunch is served at a local restaurant']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The tour} {V: includes} {O: a visit to the palace, a boat ride on the river, and lunch at a local restaurant}.

      Dua item pertama noun phrase (*a visit, a boat ride*), jadi item ketiga juga noun phrase: *lunch at a local restaurant*.

      - *eat lunch* / *to have lunch* → frasa verb.
      - *lunch is served* → clause.

      - **Arti:** Tur itu mencakup kunjungan ke istana, naik perahu di sungai, dan makan siang di restoran lokal.
      - **Kosakata:** *include* = mencakup · *palace* = istana · *boat ride* = naik perahu · *local* = lokal
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: b14
    tier: B
    type: choice
    objective: paired
    prompt: Neither the heat ____ stopped the runners from finishing the marathon.
    choices: ['nor the humidity', 'or the humidity', 'nor was the humidity', 'and humid']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Neither the heat nor the humidity} {V: stopped} {O: the runners} {K: from finishing the marathon}.

      *neither ... nor* + dua noun phrase (*the heat* / *the humidity*).

      - *or* → pasangan *either*.
      - *nor was the humidity* → clause.
      - *and humid* → adjective dan pasangannya salah.

      - **Arti:** Baik panas maupun kelembapan tidak menghentikan para pelari menyelesaikan maraton.
      - **Kosakata:** *heat* = panas · *humidity* = kelembapan · *stop ... from* = menghentikan ... dari · *finish* = menyelesaikan
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: b15
    tier: B
    type: choice
    objective: comparison
    prompt: It is easier to learn a language as a child than ____ as an adult.
    choices: ['learning it', 'you learn it', 'to learn it', 'learned it']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: It} {V: is} {O: easier} {O: to learn a language} {K: as a child} {K: than to learn it as an adult}.

      Yang dibandingkan adalah *to learn ... as a child* dengan *to learn ... as an adult*. Bentuknya sama-sama **to V**.

      - *learning it* → V-ing, tidak sejajar dengan *to learn*.
      - *you learn it* → clause.
      - *learned it* → V2.

      - **Arti:** Belajar bahasa saat masih anak-anak lebih mudah daripada belajar saat sudah dewasa.
      - **Kosakata:** *easier* = lebih mudah · *language* = bahasa · *child* = anak · *adult* = orang dewasa
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: b16
    tier: B
    type: choice
    style: error
    objective: series
    prompt: 'The [[museum]] [[displays]] paintings, sculptures, and [[showing]] ancient [[coins]].'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The museum} {V: displays} {O: paintings, sculptures, and {X: showing} ancient coins}.

      Dua item pertama noun (*paintings, sculptures*). Item ketiga harus noun juga, jadi *showing* dihapus.

      - **Perbaikan:** {S: The museum} {V: displays} {O: paintings, sculptures, and ancient coins}.
      - **Arti:** Museum itu memamerkan lukisan, patung, dan koin kuno.
      - **Kosakata:** *display* = memamerkan · *painting* = lukisan · *sculpture* = patung · *ancient* = kuno · *coin* = koin
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: b17
    tier: B
    type: choice
    style: error
    objective: word-form
    prompt: 'The [[new]] software is [[fast]], [[reliable]], and [[ease]] to use.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The new software} {V: is} {O: fast, reliable, and {X: ease} to use}.

      *fast* dan *reliable* adalah adjective, jadi item ketiga juga adjective: *easy*. *ease* adalah noun.

      - **Perbaikan:** {S: The new software} {V: is} {O: fast, reliable, and easy to use}.
      - **Arti:** Perangkat lunak baru itu cepat, andal, dan mudah digunakan.
      - **Kosakata:** *software* = perangkat lunak · *reliable* = andal · *easy to use* = mudah digunakan · *ease* = kemudahan
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: b18
    tier: B
    type: choice
    style: error
    objective: verb-form
    prompt: 'She [[enjoys]] reading novels and [[to write]] [[short]] [[stories]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: She} {V: enjoys} {O: reading novels and {X: to write} short stories}.

      *enjoy* diikuti V-ing, dan *reading* sudah V-ing, jadi pasangannya juga V-ing: *writing*.

      - **Perbaikan:** {S: She} {V: enjoys} {O: reading novels and writing short stories}.
      - **Arti:** Dia senang membaca novel dan menulis cerita pendek.
      - **Kosakata:** *enjoy* = senang · *novel* = novel · *short story* = cerita pendek
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: b19
    tier: B
    type: choice
    style: error
    objective: comparison
    prompt: 'The weather in Bali [[is]] warmer than [[Tokyo]] [[in]] [[January]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The weather in Bali} {V: is} {O: warmer} {K: than {X: Tokyo} in January}.

      Cuaca dibandingkan dengan kota. Harusnya cuaca dengan cuaca: *that in Tokyo* (= *the weather in Tokyo*).

      - **Perbaikan:** {S: The weather in Bali} {V: is} {O: warmer} {K: than that in Tokyo in January}.
      - **Arti:** Cuaca di Bali lebih hangat daripada cuaca di Tokyo pada bulan Januari.
      - **Kosakata:** *weather* = cuaca · *warmer* = lebih hangat
    source: https://en.wikipedia.org/wiki/Parallelism_(grammar)
  - id: b20
    tier: B
    type: choice
    style: error
    objective: paired
    prompt: 'The [[speech]] was [[both]] informative [[and]] [[it entertained]].'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The speech} {V: was} {O: both informative and {X: it entertained}}.

      Setelah *both* ada adjective (*informative*), sedangkan setelah *and* ada clause. Harus adjective: *entertaining*.

      - **Perbaikan:** {S: The speech} {V: was} {O: both informative and entertaining}.
      - **Arti:** Pidato itu informatif sekaligus menghibur.
      - **Kosakata:** *speech* = pidato · *informative* = informatif · *entertaining* = menghibur
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: b21
    tier: B
    type: choice
    style: error
    objective: word-form
    prompt: 'The [[athletes]] trained [[hard]], [[consistent]], and [[patiently]].'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The athletes} {V: trained} {K: hard, {X: consistent}, and patiently}.

      Tiga kata menjelaskan cara berlatih, jadi semuanya adverb. *hard* sudah adverb (bentuknya sama dengan adjective), *patiently* juga adverb. *consistent* harus *consistently*.

      - **Perbaikan:** {S: The athletes} {V: trained} {K: hard, consistently, and patiently}.
      - **Arti:** Para atlet berlatih dengan keras, konsisten, dan sabar.
      - **Kosakata:** *athlete* = atlet · *train* = berlatih · *consistently* = secara konsisten · *patiently* = dengan sabar
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: b22
    tier: B
    type: choice
    style: error
    objective: verb-form
    prompt: '[[To swim]] in the sea and hiking in the mountains [[are]] [[her]] favorite [[activities]].'
    answer: A
    explanation: |
      **Bedah kalimat:** {S: {X: To swim} in the sea and hiking in the mountains} {V: are} {O: her favorite activities}.

      Dua bagian subject dihubungkan *and*: *To swim* (to V) dan *hiking* (V-ing). Samakan menjadi V-ing: *Swimming*. *are* sudah benar karena subject-nya dua hal.

      - **Perbaikan:** {S: Swimming in the sea and hiking in the mountains} {V: are} {O: her favorite activities}.
      - **Arti:** Berenang di laut dan mendaki di pegunungan adalah kegiatan favoritnya.
      - **Kosakata:** *sea* = laut · *hike* = mendaki · *favorite* = favorit · *activity* = kegiatan
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: b23
    tier: B
    type: choice
    style: error
    objective: paired
    prompt: 'The [[manager]] [[neither]] [[answered]] the phone [[or]] replied to the email.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The manager} {V: neither answered} {O: the phone} {X: or} {V: replied} {K: to the email}.

      *neither* berpasangan dengan **nor**, bukan *or*.

      - **Perbaikan:** {S: The manager} {V: neither answered} {O: the phone} nor {V: replied} {K: to the email}.
      - **Arti:** Manajer itu tidak mengangkat telepon dan juga tidak membalas email.
      - **Kosakata:** *answer the phone* = mengangkat telepon · *reply to* = membalas
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: b24
    tier: B
    type: choice
    style: error
    objective: series
    prompt: 'The committee discussed the budget, reviewed the proposals, and [[a vote was taken]] [[on]] [[the]] [[final plan]].'
    answer: A
    explanation: |
      **Bedah kalimat:** {S: The committee} {V: discussed} {O: the budget}, {V: reviewed} {O: the proposals}, and {X: a vote was taken} on the final plan.

      Dua item pertama verb aktif dengan subject *the committee*. Item ketiga tiba-tiba jadi clause pasif dengan subject baru. Samakan: *took a vote* / *voted*.

      - **Perbaikan:** … {V: reviewed} {O: the proposals}, and {V: took} {O: a vote} {K: on the final plan}.
      - **Arti:** Panitia itu membahas anggaran, meninjau proposal, dan melakukan pemungutan suara atas rencana akhir.
      - **Kosakata:** *committee* = panitia · *budget* = anggaran · *review* = meninjau · *proposal* = proposal · *take a vote* = melakukan pemungutan suara
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: b25
    tier: B
    type: choice
    style: error
    objective: comparison
    prompt: 'Taking the train [[is]] often faster than [[to drive]] [[during]] [[rush]] hour.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: Taking the train} {V: is} {K: often} {O: faster} {K: than {X: to drive} during rush hour}.

      Subject-nya gerund (*Taking*), jadi pembandingnya juga gerund: *driving*.

      - **Perbaikan:** {S: Taking the train} {V: is} {K: often} {O: faster} {K: than driving during rush hour}.
      - **Arti:** Naik kereta sering kali lebih cepat daripada menyetir saat jam sibuk.
      - **Kosakata:** *take the train* = naik kereta · *faster* = lebih cepat · *rush hour* = jam sibuk
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html

  # ---------------------------------------------------------------- Tier C: kalimat panjang & jebakan
  - id: c01
    tier: C
    type: choice
    objective: series
    prompt: Early settlers in the region survived by hunting wild animals, gathering fruits and roots, and ____.
    choices: ['they fished in the rivers', 'fishing in the rivers', 'to fish in the rivers', 'fish in the rivers']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: Early settlers in the region} {V: survived} {K: by hunting wild animals, gathering fruits and roots, and fishing in the rivers}.

      Setelah *by* ada V-ing (*hunting, gathering*), jadi item ketiga juga V-ing. Jangan terkecoh oleh *and* kecil di dalam item kedua (*fruits and roots*).

      - *they fished* → clause. *to fish* → to V. *fish* → V1.

      - **Arti:** Para pemukim awal di wilayah itu bertahan hidup dengan berburu hewan liar, mengumpulkan buah dan umbi, serta menangkap ikan di sungai.
      - **Kosakata:** *settler* = pemukim · *survive* = bertahan hidup · *hunt* = berburu · *gather* = mengumpulkan · *root* = umbi, akar · *fish* = menangkap ikan
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: c02
    tier: C
    type: choice
    style: error
    objective: word-form
    prompt: 'Successful [[entrepreneurs]] are usually [[creative]], [[determined]], and [[willingness]] to take risks.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: Successful entrepreneurs} {V: are} {K: usually} {O: creative, determined, and {X: willingness} to take risks}.

      *creative* dan *determined* adalah adjective, jadi item ketiga juga adjective: *willing* (bersedia). *willingness* adalah noun.

      - **Perbaikan:** {S: Successful entrepreneurs} {V: are} {K: usually} {O: creative, determined, and willing to take risks}.
      - **Arti:** Pengusaha yang sukses biasanya kreatif, gigih, dan bersedia mengambil risiko.
      - **Kosakata:** *entrepreneur* = pengusaha · *creative* = kreatif · *determined* = gigih · *willing to* = bersedia · *take risks* = mengambil risiko
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: c03
    tier: C
    type: choice
    objective: comparison
    prompt: The diet of the giant panda is far less varied than ____.
    choices: ['that of most other bears', 'most other bears', 'most other bears are', 'of most other bears']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The diet of the giant panda} {V: is} {O: far less varied} {K: than that of most other bears}.

      Makanan panda dibandingkan dengan **makanan** beruang lain. *diet* tunggal → *that of*.

      - *most other bears* / *... are* → membandingkan makanan dengan hewan.
      - *of most other bears* → tidak ada noun pembanding.

      - **Arti:** Makanan panda raksasa jauh kurang beragam dibandingkan makanan kebanyakan beruang lainnya.
      - **Kosakata:** *diet* = pola makan, makanan · *giant panda* = panda raksasa · *varied* = beragam · *bear* = beruang
    source: https://en.wikipedia.org/wiki/Parallelism_(grammar)
  - id: c04
    tier: C
    type: choice
    style: error
    objective: paired
    prompt: 'The new policy [[aims]] [[not only]] to reduce costs but also [[improving]] [[customer]] service.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The new policy} {V: aims} {O: not only to reduce costs but also {X: improving} customer service}.

      Setelah *not only* ada **to V** (*to reduce*), jadi setelah *but also* juga to V: *to improve*.

      - **Perbaikan:** … {O: not only to reduce costs but also to improve customer service}.
      - **Arti:** Kebijakan baru itu bertujuan tidak hanya untuk mengurangi biaya, tetapi juga untuk meningkatkan layanan pelanggan.
      - **Kosakata:** *policy* = kebijakan · *aim* = bertujuan · *reduce* = mengurangi · *cost* = biaya · *improve* = meningkatkan · *customer service* = layanan pelanggan
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: c05
    tier: C
    type: choice
    objective: verb-form
    prompt: In the 19th century, rubber was harvested in the Amazon, shipped across the Atlantic, and ____ into tires and shoes.
    choices: ['manufacturing', 'they manufactured it', 'to manufacture', 'manufactured']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: In the 19th century}, {S: rubber} {V: was harvested} {K: in the Amazon}, {V: shipped} {K: across the Atlantic}, and {V: manufactured} {K: into tires and shoes}.

      Tiga verb pasif dengan satu *was*: *was harvested, (was) shipped, (was) manufactured* → semuanya V3.

      - *manufacturing* → V-ing (aktif).
      - *they manufactured it* → clause aktif dengan subject baru.
      - *to manufacture* → to V.

      - **Arti:** Pada abad ke-19, karet dipanen di Amazon, dikirim menyeberangi Atlantik, dan diolah menjadi ban dan sepatu.
      - **Kosakata:** *rubber* = karet · *harvest* = memanen · *ship* = mengirim · *manufacture into* = mengolah menjadi · *tire* = ban
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: c06
    tier: C
    type: choice
    style: error
    objective: series
    prompt: 'The report recommends that the city plant more trees, build bike lanes, and [[reducing]] [[car]] [[traffic]] [[in]] the center.'
    answer: A
    explanation: |
      **Bedah kalimat:** {S: The report} {V: recommends} [{C: that} {S: the city} {V: plant} {O: more trees}, {V: build} {O: bike lanes}, and {X: reducing} car traffic {K: in the center}].

      Setelah *recommend that*, verb-nya bentuk dasar (subjunctive): *plant, build*, jadi item ketiga juga V1: *reduce*.

      - **Perbaikan:** … {V: plant} {O: more trees}, {V: build} {O: bike lanes}, and {V: reduce} {O: car traffic} {K: in the center}].
      - **Arti:** Laporan itu merekomendasikan agar kota menanam lebih banyak pohon, membangun jalur sepeda, dan mengurangi lalu lintas mobil di pusat kota.
      - **Kosakata:** *recommend* = merekomendasikan · *bike lane* = jalur sepeda · *reduce* = mengurangi · *traffic* = lalu lintas
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: c07
    tier: C
    type: choice
    objective: paired
    prompt: Volcanic eruptions can affect the climate either by releasing ash into the atmosphere ____.
    choices: ['or the emission of sulfur gases', 'nor by emitting sulfur gases', 'or by emitting sulfur gases', 'or sulfur gases are emitted']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: Volcanic eruptions} {V: can affect} {O: the climate} {K: either by releasing ash into the atmosphere or by emitting sulfur gases}.

      Sisi pertama **by + V-ing** (*by releasing*), jadi sisi kedua juga *by + V-ing*: *by emitting*.

      - *or the emission of* → noun phrase.
      - *nor* → pasangan *neither*.
      - *or sulfur gases are emitted* → clause.

      - **Arti:** Letusan gunung berapi dapat memengaruhi iklim, baik dengan melepaskan abu ke atmosfer maupun dengan mengeluarkan gas belerang.
      - **Kosakata:** *volcanic eruption* = letusan gunung berapi · *affect* = memengaruhi · *release* = melepaskan · *ash* = abu · *emit* = mengeluarkan · *sulfur* = belerang
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: c08
    tier: C
    type: choice
    style: error
    objective: comparison
    prompt: 'The bones of birds [[are]] much lighter than [[mammals]] [[of]] [[similar]] size.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The bones of birds} {V: are} {O: much lighter} {K: than {X: mammals} of similar size}.

      Tulang dibandingkan dengan hewan. Harusnya tulang dengan tulang. *bones* jamak → *those of mammals*.

      - **Perbaikan:** … {K: than those of mammals of similar size}.
      - **Arti:** Tulang burung jauh lebih ringan daripada tulang mamalia yang berukuran serupa.
      - **Kosakata:** *bone* = tulang · *lighter* = lebih ringan · *mammal* = mamalia · *similar size* = ukuran serupa
    source: https://en.wikipedia.org/wiki/Parallelism_(grammar)
  - id: c09
    tier: C
    type: choice
    objective: word-form
    prompt: The success of the program depends on careful planning, adequate funding, and ____.
    choices: ['the cooperation of local communities', 'local communities cooperating', 'to cooperate with local communities', 'local communities must cooperate']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The success of the program} {V: depends} {K: on careful planning, adequate funding, and the cooperation of local communities}.

      Dua item pertama berpola adjective + noun (*careful planning, adequate funding*). Item ketiga juga harus noun phrase: *the cooperation of local communities*.

      - *local communities cooperating* → frasa V-ing.
      - *to cooperate* → to V. *... must cooperate* → clause.

      - **Arti:** Keberhasilan program itu bergantung pada perencanaan yang matang, pendanaan yang memadai, dan kerja sama masyarakat setempat.
      - **Kosakata:** *depend on* = bergantung pada · *planning* = perencanaan · *adequate* = memadai · *funding* = pendanaan · *cooperation* = kerja sama · *community* = masyarakat
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: c10
    tier: C
    type: choice
    style: error
    objective: verb-form
    prompt: 'The [[scientists]] were [[trained]] to observe [[carefully]], record data accurately, and [[reporting]] their findings honestly.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The scientists} {V: were trained} {O: to observe carefully, (to) record data accurately, and {X: reporting} their findings honestly}.

      Satu *to* untuk tiga verb: *observe, record* → V1, jadi item ketiga juga V1: *report*.

      - **Perbaikan:** … {O: to observe carefully, record data accurately, and report their findings honestly}.
      - **Arti:** Para ilmuwan itu dilatih untuk mengamati dengan cermat, mencatat data dengan akurat, dan melaporkan temuan mereka dengan jujur.
      - **Kosakata:** *train* = melatih · *observe* = mengamati · *record* = mencatat · *accurately* = dengan akurat · *finding* = temuan · *honestly* = dengan jujur
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: c11
    tier: C
    type: choice
    objective: paired
    prompt: The ancient city was abandoned not because of war but ____.
    choices: ['the river dried up', 'because the river dried up', 'because of the river dried up', 'due to drying the river']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The ancient city} {V: was abandoned} {K: not because of war but because the river dried up}.

      Pola *not A but B*: A dan B sama-sama **alasan**. Sisi pertama *because of + noun*, sisi kedua punya clause (*the river dried up*), jadi pakai connector *because*. Polanya tetap sejajar sebagai alasan.

      - *the river dried up* → tanpa penanda alasan.
      - *because of the river dried up* → *because of* + clause.
      - *due to drying the river* → maknanya jadi orang yang mengeringkan sungai.

      - **Arti:** Kota kuno itu ditinggalkan bukan karena perang, melainkan karena sungainya mengering.
      - **Kosakata:** *ancient* = kuno · *abandon* = meninggalkan · *war* = perang · *dry up* = mengering
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html
  - id: c12
    tier: C
    type: choice
    style: error
    objective: series
    prompt: 'Good study habits [[include]] setting clear goals, [[reviewing]] notes regularly, and [[sufficient]] [[sleep]].'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: Good study habits} {V: include} {O: setting clear goals, reviewing notes regularly, and {X: sufficient} sleep}.

      Dua item pertama V-ing + object (*setting goals, reviewing notes*). Item ketiga harus V-ing juga: *getting enough sleep* / *sleeping enough*. Bagian yang perlu diganti adalah *sufficient*.

      - **Perbaikan:** … {O: setting clear goals, reviewing notes regularly, and getting sufficient sleep}.
      - **Arti:** Kebiasaan belajar yang baik meliputi menetapkan tujuan yang jelas, mengulang catatan secara teratur, dan tidur yang cukup.
      - **Kosakata:** *study habit* = kebiasaan belajar · *set a goal* = menetapkan tujuan · *review* = mengulang · *regularly* = secara teratur · *sufficient* = cukup
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parallel_structure.html

---

# Parallel Structure

**Parallel structure** (kesejajaran) artinya bagian-bagian yang dihubungkan oleh *and, but, or*,
oleh pasangan seperti *both ... and*, atau oleh *than / as* harus punya **bentuk yang sama**.
Noun dengan noun, V-ing dengan V-ing, adjective dengan adjective.

```text
She likes  swimming,  hiking,  and  cycling.        ✅ V-ing, V-ing, V-ing
She likes  swimming,  hiking,  and  to cycle.       ❌ V-ing, V-ing, to V
```

Di Written Expression, ini salah satu tipe soal yang paling sering muncul. Biasanya item terakhir
dalam daftar yang dibuat "beda sendiri".

| Label | Di modul ini dipakai untuk |
|---|---|
| {S: S} | Subject |
| {V: V} | Verb |
| {O: O} | Object / pelengkap, termasuk daftar yang sejajar |
| {K: K} | Keterangan |
| {C: C} | Connector |
| {X: X} | Bagian yang tidak sejajar |

## Di BEPT muncul seperti ini

**Structure:**

> Bamboo is used for building houses, making furniture, and ____.
>
> (A) to produce paper · (B) paper is produced · (C) producing paper · (D) production of paper

{S: Bamboo} {V: is used} {K: for building houses, making furniture, and producing paper}.

Dua item pertama V-ing, jadi jawabannya **(C) producing paper**.

*Arti: Bambu digunakan untuk membangun rumah, membuat perabot, dan memproduksi kertas.*

**Written Expression:**

> The *new* (A) software is *fast* (B), *reliable* (C), and *ease* (D) to use.

{S: The new software} {V: is} {O: fast, reliable, and {X: ease} to use}.

*fast, reliable* adalah adjective, sedangkan *ease* noun. Harusnya *easy*. Jawabannya **(D)**.

*Arti: Perangkat lunak baru itu cepat, andal, dan mudah digunakan.*

## Cara mengecek

1. Cari penghubungnya: **and, but, or**, pasangan **both/either/neither/not only**, atau **than / as**.
2. Lihat bentuk bagian **pertama** (biasanya bagian yang tidak digarisbawahi).
3. Pastikan bagian lain bentuknya sama.

| Jenis | ✅ Sejajar | ❌ Tidak sejajar |
|---|---|---|
| Noun | patience, creativity, and **care** | patience, creativity, and {X: careful} |
| Adjective | smart, friendly, and **honest** | smart, friendly, and {X: honesty} |
| Adverb | slowly and **clearly** | slowly and {X: clear} |
| V-ing | reading novels and **writing** stories | reading novels and {X: to write} stories |
| to V | to read and (to) **write** | to read and {X: writing} |
| Verb utama | cleaned, washed, and **watered** | cleaned, washed, and {X: water} |
| Pasif | was caught and **taken** | was caught and {X: took} |

*Arti: kesabaran, kreativitas, dan kehati-hatian · cerdas, ramah, dan jujur · pelan dan jelas ·
membaca novel dan menulis cerita · membaca dan menulis · membersihkan, mencuci, dan menyiram ·
ditangkap dan dibawa.*

> [!TIP]
> Satu *to* atau satu auxiliary di depan bisa berlaku untuk semua item:
> *to read, write, and speak* · *was harvested, shipped, and manufactured*.
> Jadi item berikutnya tetap V1 / V3, **jangan** diubah jadi V-ing.

## Pasangan (correlative)

| Pasangan | Arti | Contoh sejajar |
|---|---|---|
| both ... **and** | baik ... maupun | both **talented** and **hardworking** |
| either ... **or** | atau ... atau | either **on Saturday** or **on Sunday** |
| neither ... **nor** | baik ... maupun tidak | neither **the heat** nor **the humidity** |
| not only ... **but also** | tidak hanya ... tetapi juga | not only **to reduce** costs but also **to improve** service |

> [!WARNING]
> Perhatikan **posisi** kata pertama pasangannya. Apa pun yang ada setelah *either*, harus ada juga
> setelah *or*:
> ❌ *She wants **either to study** medicine **or law**.* → ✅ *She wants to study **either medicine or law**.*

## Perbandingan (than / as)

Bandingkan hal yang **sejenis**. Jebakan klasiknya membandingkan sesuatu milik A dengan A sendiri.

| ❌ Salah | ✅ Benar | Arti |
|---|---|---|
| The climate of Malang is cooler than {X: Surabaya}. | ... than **that of** Surabaya. | iklim vs iklim |
| The salaries of nurses are lower than {X: doctors}. | ... than **those of** doctors. | gaji vs gaji |
| My phone is cheaper than {X: you}. | ... than **yours**. | ponsel vs ponsel |
| Reading is more relaxing than {X: to watch} TV. | ... than **watching** TV. | V-ing vs V-ing |

- **that of** → noun tunggal (*the climate, the population, the diet*)
- **those of** → noun jamak (*the salaries, the bones*)

## Alur mengerjakan soal

```mermaid
flowchart TD
  A["Ada and / or / but / both / either / neither / not only / than?"] -->|ya| B["Tentukan bentuk bagian pertama"]
  A -->|tidak| Z["Cek topik lain"]
  B --> C{"Bentuk bagian lain sama?"}
  C -->|tidak| D["Itu jawabannya: ubah ke bentuk yang sama"]
  C -->|ya| E{"Perbandingan: yang dibandingkan sejenis?"}
  E -->|tidak| F["Tambah that of / those of / yours"]
  E -->|ya| G["Bagian ini aman"]
```

## Ringkasan satu layar

| Cek | Aturan |
|---|---|
| Daftar A, B, and C | ketiganya satu bentuk |
| Noun / adj / adv | jangan campur *safety* dengan *safe*, *clearly* dengan *clear* |
| Verb | V-ing ↔ V-ing · to V ↔ (to) V1 · V2 ↔ V2 · pasif ↔ pasif |
| Satu *to* / *was* | berlaku untuk semua item, item berikutnya tetap V1 / V3 |
| Pasangan | both–and · either–or · neither–nor · not only–but also |
| Posisi pasangan | yang ada setelah kata pertama harus ada juga setelah kata kedua |
| Perbandingan | sejenis: that of (tunggal) · those of (jamak) · yours / mine |

---
format: 1
id: bept-inversion
course:
  slug: bept
  title: BEPT
  description: Persiapan Brawijaya English Proficiency Test (format TOEFL ITP) — Structure & Written Expression, Reading, Listening.
title: Inversion
summary: Kapan urutan subject dan verb dibalik, yaitu setelah kata negatif (Never, Seldom, Not until), Only + keterangan, keterangan tempat, so/neither, dan so + adjective. Juga kapan tidak boleh dibalik.
order: 8
version: 1
status: draft
updated: '2026-12-08'
quiz:
  A: 15
  B: 10
  C: 7
objectives:
  - id: negative
    text: 'Kata negatif/terbatas di awal kalimat (Never, Seldom, Rarely, Hardly, No sooner, Not until, At no time) → auxiliary + S + V'
  - id: only
    text: 'Only + keterangan di awal kalimat → inversi di clause utama'
  - id: place
    text: 'Keterangan tempat di awal kalimat + verb + subject (tanpa do/does/did)'
  - id: so-neither
    text: 'so / neither / nor + auxiliary + S, dan So + adjective + be + S'
  - id: conditional-inv
    text: 'Inversi conditional tanpa if: Had + S + V3, Were + S, Should + S + V1'
  - id: no-inversion
    text: 'Kapan tidak dibalik: Only + subject, never di tengah kalimat, kalimat biasa'
sources:
  - title: ETS — TOEFL ITP Test Content (Structure and Written Expression)
    url: https://www.ets.org/toefl/itp/test-content.html
  - title: Wikipedia — Subject–auxiliary inversion
    url: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - title: Wikipedia — Negative inversion
    url: https://en.wikipedia.org/wiki/Negative_inversion
  - title: Wikipedia — Locative inversion
    url: https://en.wikipedia.org/wiki/Locative_inversion
questions:
  # ---------------------------------------------------------------- Tier A: mengenali pola
  - id: a01
    tier: A
    type: choice
    objective: negative
    prompt: Never ____ such a beautiful sunset.
    choices: ['have I seen', 'I have seen']
    answer: A
    explanation: |
      **Kalimat lengkap:** {K: Never} {V: have} {S: I} {V: seen} {O: such a beautiful sunset}.

      Kata negatif (*Never*) di **awal kalimat** membuat auxiliary pindah ke depan subject, seperti pertanyaan: *have I seen*.

      - *I have seen* → urutan biasa, hanya benar kalau *never* ada di tengah (*I have never seen*).

      - **Arti:** Belum pernah aku melihat matahari terbenam seindah itu.
      - **Kosakata:** *never* = tidak pernah · *sunset* = matahari terbenam
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: a02
    tier: A
    type: choice
    objective: negative
    prompt: Rarely ____ late for class.
    choices: ['she is', 'is she']
    answer: B
    explanation: |
      **Kalimat lengkap:** {K: Rarely} {V: is} {S: she} {O: late} {K: for class}.

      *Rarely* (jarang) di awal → inversi: *be* pindah ke depan subject → *is she*.

      - **Arti:** Jarang sekali dia terlambat masuk kelas.
      - **Kosakata:** *rarely* = jarang · *late* = terlambat
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: a03
    tier: A
    type: choice
    objective: only
    prompt: Only after the meeting ____ the truth.
    choices: ['we learned', 'did we learn']
    answer: B
    explanation: |
      **Kalimat lengkap:** {K: Only after the meeting} {V: did} {S: we} {V: learn} {O: the truth}.

      *Only + keterangan waktu* di awal → inversi. Karena verb-nya *learned* (tanpa auxiliary), kita pakai *did* + V1: *did we learn*.

      - **Arti:** Baru setelah rapat itulah kami mengetahui kebenarannya.
      - **Kosakata:** *only after* = baru setelah · *learn the truth* = mengetahui kebenaran
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - id: a04
    tier: A
    type: choice
    objective: place
    prompt: On the hill ____ an old castle.
    choices: ['stands', 'does stand']
    answer: A
    explanation: |
      **Kalimat lengkap:** {K: On the hill} {V: stands} {S: an old castle}.

      Keterangan **tempat** di awal → verb utama langsung pindah ke depan subject, **tanpa** do/does.

      - *does stand* → do-support tidak dipakai di inversi tempat.

      - **Arti:** Di atas bukit itu berdiri sebuah kastil tua.
      - **Kosakata:** *hill* = bukit · *stand* = berdiri · *castle* = kastil, benteng
    source: https://en.wikipedia.org/wiki/Locative_inversion
  - id: a05
    tier: A
    type: choice
    objective: so-neither
    prompt: I like coffee, and so ____ my sister.
    choices: ['is', 'does']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: I} {V: like} {O: coffee}, {C: and} so {V: does} {S: my sister}.

      *so + auxiliary + subject* = "begitu juga". Auxiliary-nya mengikuti verb pertama: *like* (present, tanpa auxiliary) → *does* untuk subject tunggal.

      - *is* → hanya kalau kalimat pertama memakai *be* (*I am tired, and so is she*).

      - **Arti:** Aku suka kopi, dan kakakku juga.
      - **Kosakata:** *so does* = begitu juga · *sister* = saudara perempuan
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - id: a06
    tier: A
    type: choice
    objective: so-neither
    prompt: He can't swim, and neither ____ I.
    choices: ['do', 'can']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: He} {V: can't swim}, {C: and} neither {V: can} {S: I}.

      *neither + auxiliary + subject* = "juga tidak". Auxiliary-nya sama dengan kalimat pertama: *can*.

      - **Arti:** Dia tidak bisa berenang, dan aku juga tidak bisa.
      - **Kosakata:** *swim* = berenang · *neither can I* = aku juga tidak bisa
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - id: a07
    tier: A
    type: choice
    objective: no-inversion
    prompt: Only John ____ the answer.
    choices: ['knows', 'do know']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Only John} {V: knows} {O: the answer}.

      Di sini *Only* menempel pada **subject** (*John*), bukan pada keterangan. Jadi **tidak ada inversi**. Urutannya biasa: S + V, dan verb mengikuti *John* (tunggal): *knows*.

      - *do know* → bentuk jamak, tidak cocok dengan *John*.

      - **Arti:** Hanya John yang tahu jawabannya.
      - **Kosakata:** *only* = hanya · *answer* = jawaban
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - id: a08
    tier: A
    type: choice
    objective: negative
    prompt: Seldom ____ in such a quiet place.
    choices: ['we have lived', 'we lived', 'have we lived', 'lived we']
    answer: C
    explanation: |
      **Kalimat lengkap:** {K: Seldom} {V: have} {S: we} {V: lived} {K: in such a quiet place}.

      *Seldom* (jarang) di awal → auxiliary (*have*) + subject (*we*) + V3.

      - *we have lived* / *we lived* → urutan biasa.
      - *lived we* → main verb tidak boleh dipindah langsung. Yang dipindah auxiliary.

      - **Arti:** Jarang sekali kami tinggal di tempat setenang ini.
      - **Kosakata:** *seldom* = jarang · *quiet* = tenang, sepi
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: a09
    tier: A
    type: choice
    objective: negative
    prompt: Hardly ____ the house when it started to rain.
    choices: ['I had left', 'I left', 'left I', 'had I left']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: Hardly} {V: had} {S: I} {V: left} {O: the house} {C: when} {S: it} {V: started} {O: to rain}.

      *Hardly ... when* = baru saja ... ketika. *Hardly* di awal → *had I left*.

      - **Arti:** Baru saja aku meninggalkan rumah ketika hujan mulai turun.
      - **Kosakata:** *hardly ... when* = baru saja ... ketika · *leave* (V3 *left*) = meninggalkan
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: a10
    tier: A
    type: choice
    objective: negative
    prompt: No sooner had the bus left ____ I arrived at the stop.
    choices: ['when', 'then', 'than', 'that']
    answer: C
    explanation: |
      **Kalimat lengkap:** {K: No sooner} {V: had} {S: the bus} {V: left} {C: than} {S: I} {V: arrived} {K: at the stop}.

      Pasangan tetap: **No sooner ... than** (baru saja ... ketika). Bandingkan dengan *Hardly / Scarcely ... when*.

      - **Arti:** Baru saja bus itu berangkat, aku tiba di halte.
      - **Kosakata:** *no sooner ... than* = baru saja ... ketika · *stop* = halte
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: a11
    tier: A
    type: choice
    objective: negative
    prompt: Not until he lost his job ____ the value of money.
    choices: ['he realized', 'he did realize', 'realized he', 'did he realize']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: Not until he lost his job} {V: did} {S: he} {V: realize} {O: the value of money}.

      *Not until ...* di awal → inversi terjadi di **clause utama** (bukan di clause *until*). *realized* → *did he realize*.

      - **Arti:** Baru setelah kehilangan pekerjaannya dia menyadari nilai uang.
      - **Kosakata:** *not until* = baru setelah · *lose* (V2 *lost*) = kehilangan · *realize* = menyadari · *value* = nilai
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: a12
    tier: A
    type: choice
    objective: place
    prompt: 'Diagnosis kalimat ini: *Here comes the bus.*'
    choices: ['Kurang subject', 'Kurang verb', 'Urutan salah', 'Sudah benar']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: Here} {V: comes} {S: the bus}.

      *Here / There* + verb gerak + subject noun adalah inversi tempat yang benar. Subject-nya *the bus*, dan verb-nya *comes* (tunggal).

      Catatan: kalau subject-nya pronoun, tidak dibalik: *Here it comes*.

      - **Arti:** Itu dia busnya datang.
      - **Kosakata:** *here comes* = itu dia datang
    source: https://en.wikipedia.org/wiki/Locative_inversion
  - id: a13
    tier: A
    type: choice
    objective: negative
    prompt: 'Diagnosis kalimat ini: *Never I have been to Japan.*'
    choices: ['Sudah benar', 'Kurang verb', 'Urutan salah: harus Never have I been', 'Kurang subject']
    answer: C
    explanation: |
      **Bedah kalimat:** {K: Never} {X: I have} been {K: to Japan}.

      *Never* di awal kalimat mewajibkan inversi.

      - **Perbaikan:** {K: Never} {V: have} {S: I} {V: been} {K: to Japan}. Atau tanpa inversi: *I have never been to Japan.*
      - **Arti:** Aku belum pernah ke Jepang.
      - **Kosakata:** *have been to* = pernah pergi ke
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: a14
    tier: A
    type: choice
    objective: so-neither
    prompt: So beautiful ____ that everyone stopped to look.
    choices: ['the view was', 'the view', 'was the view', 'did the view']
    answer: C
    explanation: |
      **Kalimat lengkap:** {K: So beautiful} {V: was} {S: the view} [{C: that} {S: everyone} {V: stopped} {O: to look}].

      *So + adjective* di awal → *be* + subject: *was the view*.

      - *the view was* → urutan biasa (benar kalau *so beautiful* di belakang).
      - *did the view* → *be* tidak memakai *did*.

      - **Arti:** Begitu indahnya pemandangan itu sehingga semua orang berhenti untuk melihat.
      - **Kosakata:** *view* = pemandangan · *stop* = berhenti
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - id: a15
    tier: A
    type: choice
    objective: only
    prompt: Only in emergencies ____ this door.
    choices: ['you should open', 'should you open', 'you open', 'open you']
    answer: B
    explanation: |
      **Kalimat lengkap:** {K: Only in emergencies} {V: should} {S: you} {V: open} {O: this door}.

      *Only + keterangan* di awal → modal (*should*) pindah ke depan subject.

      - **Arti:** Hanya dalam keadaan darurat kamu boleh membuka pintu ini.
      - **Kosakata:** *emergency* = keadaan darurat · *open* = membuka · *door* = pintu
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - id: a16
    tier: A
    type: choice
    objective: no-inversion
    prompt: 'Diagnosis kalimat ini: *We have never seen such a big crowd.*'
    choices: ['Urutan salah: harus never have we', 'Kurang verb', 'Kurang subject', 'Sudah benar']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: We} {V: have never seen} {O: such a big crowd}.

      *never* ada di **tengah** kalimat, bukan di awal, jadi **tidak ada inversi**. Urutannya biasa dan benar.

      - **Arti:** Kami belum pernah melihat kerumunan sebesar itu.
      - **Kosakata:** *crowd* = kerumunan · *such a big* = sebesar itu
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: a17
    tier: A
    type: choice
    objective: place
    prompt: Into the room ____.
    choices: ['the children did run', 'did the children run', 'ran the children', 'ran']
    answer: C
    explanation: |
      **Kalimat lengkap:** {K: Into the room} {V: ran} {S: the children}.

      Keterangan tempat/arah di awal + verb gerak → verb utama langsung di depan subject, **tanpa** *did*.

      - *did the children run* → do-support tidak dipakai di inversi tempat.
      - *ran* → tidak ada subject.

      - **Arti:** Ke dalam ruangan itu berlarilah anak-anak.
      - **Kosakata:** *into* = ke dalam · *run* (V2 *ran*) = berlari
    source: https://en.wikipedia.org/wiki/Locative_inversion
  - id: a18
    tier: A
    type: choice
    objective: negative
    prompt: At no time ____ the students leave the exam room.
    choices: ['they may', 'are', 'did they', 'may']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: At no time} {V: may} {S: the students} {V: leave} {O: the exam room}.

      *At no time* (sama sekali tidak) adalah ungkapan negatif → modal + subject: *may the students leave*.

      - *they may* → subject ganda.
      - *are* → *are the students leave* tidak gramatikal.
      - *did they* → subject ganda.

      - **Arti:** Para siswa sama sekali tidak boleh meninggalkan ruang ujian.
      - **Kosakata:** *at no time* = sama sekali tidak · *leave* = meninggalkan · *exam room* = ruang ujian
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: a19
    tier: A
    type: choice
    objective: so-neither
    prompt: She didn't finish the test, and ____.
    choices: ['neither did I', 'neither I did', 'I neither did', 'so did I']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: She} {V: didn't finish} {O: the test}, {C: and} neither {V: did} {S: I}.

      Kalimat negatif → **neither** + auxiliary (*did*) + subject (*I*).

      - *neither I did* / *I neither did* → tidak dibalik.
      - *so did I* → untuk kalimat **positif**.

      - **Arti:** Dia tidak menyelesaikan tesnya, dan aku juga tidak.
      - **Kosakata:** *finish* = menyelesaikan · *neither did I* = aku juga tidak
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - id: a20
    tier: A
    type: choice
    objective: negative
    prompt: Apa akibat kata *Seldom* di **awal** kalimat?
    choices: ['Urutan berubah menjadi auxiliary + subject (inversi)', 'Seldom menjadi subject', 'Seldom menjadi verb utama', 'Auxiliary harus dihapus']
    answer: A
    explanation: |
      Kata negatif atau terbatas di **awal** kalimat (*Seldom, Never, Rarely, Hardly, Not until, Only after...*) membuat urutan kalimatnya seperti pertanyaan: **auxiliary + subject + verb**.

      - {S: She} {V: seldom eats} {O: meat}. → {K: Seldom} {V: does} {S: she} {V: eat} {O: meat}.

      - **Arti:** Dia jarang makan daging.
      - **Kosakata:** *seldom* = jarang · *meat* = daging
    source: https://en.wikipedia.org/wiki/Negative_inversion

  # ---------------------------------------------------------------- Tier B: format BEPT
  - id: b01
    tier: B
    type: choice
    objective: negative
    prompt: Not until the 20th century ____ allowed to vote in most countries.
    choices: ['women were', 'women did', 'did women be', 'were women']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: Not until the 20th century} {V: were} {S: women} {V: allowed} {O: to vote} {K: in most countries}.

      *Not until* di awal → inversi. Verb-nya pasif (*were allowed*), jadi *were* pindah ke depan: *were women allowed*.

      - *women were* → urutan biasa.
      - *women did* / *did women be* → bentuk salah.

      - **Arti:** Baru pada abad ke-20 perempuan diizinkan memberikan suara di sebagian besar negara.
      - **Kosakata:** *not until* = baru (pada) · *allow* = mengizinkan · *vote* = memberikan suara
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: b02
    tier: B
    type: choice
    objective: only
    prompt: Only by working together ____ solve this problem.
    choices: ['we can', 'we could have', 'can', 'can we']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: Only by working together} {V: can} {S: we} {V: solve} {O: this problem}.

      *Only + by ...* (keterangan cara) di awal → modal + subject: *can we*.

      - *we can* / *we could have* → urutan biasa.
      - *can* → tidak ada subject.

      - **Arti:** Hanya dengan bekerja sama kita dapat menyelesaikan masalah ini.
      - **Kosakata:** *work together* = bekerja sama · *solve* = menyelesaikan · *problem* = masalah
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - id: b03
    tier: B
    type: choice
    objective: place
    prompt: In the center of the square ____.
    choices: ['stands a statue of the founder', 'a statue of the founder does stand', 'does a statue of the founder stand', 'standing a statue of the founder']
    answer: A
    explanation: |
      **Kalimat lengkap:** {K: In the center of the square} {V: stands} {S: a statue of the founder}.

      Keterangan tempat di awal → verb + subject, **tanpa** do-support.

      - *a statue ... does stand* → urutan biasa dengan *does* penegas, tidak wajar di sini.
      - *does a statue ... stand* → inversi tempat tidak memakai *does*.
      - *standing* → bukan verb utama.

      - **Arti:** Di tengah alun-alun berdiri patung sang pendiri.
      - **Kosakata:** *center* = tengah · *square* = alun-alun · *statue* = patung · *founder* = pendiri
    source: https://en.wikipedia.org/wiki/Locative_inversion
  - id: b04
    tier: B
    type: choice
    objective: negative
    prompt: Seldom ____ such a large crowd at a local football match.
    choices: ['one sees', 'one does see', 'sees one', 'does one see']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: Seldom} {V: does} {S: one} {V: see} {O: such a large crowd} {K: at a local football match}.

      *Seldom* di awal + verb present tanpa auxiliary → *does* + subject + V1.

      - **Arti:** Jarang sekali kita melihat kerumunan sebesar itu di pertandingan sepak bola lokal.
      - **Kosakata:** *seldom* = jarang · *one* = seseorang, kita · *crowd* = kerumunan · *match* = pertandingan
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: b05
    tier: B
    type: choice
    objective: negative
    prompt: Not only ____ the exam, but she also received the highest score.
    choices: ['she passed', 'passed she', 'she did pass', 'did she pass']
    answer: D
    explanation: |
      **Kalimat lengkap:** {C: Not only} {V: did} {S: she} {V: pass} {O: the exam}, {C: but} {S: she} {K: also} {V: received} {O: the highest score}.

      *Not only* di **awal kalimat** → inversi: *did she pass*.

      - **Arti:** Dia tidak hanya lulus ujian, tetapi juga mendapat nilai tertinggi.
      - **Kosakata:** *not only ... but also* = tidak hanya ... tetapi juga · *score* = nilai
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: b06
    tier: B
    type: choice
    objective: negative
    prompt: Scarcely ____ the stage when the lights went out.
    choices: ['the singer had stepped onto', 'stepped the singer onto', 'the singer stepped onto', 'had the singer stepped onto']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: Scarcely} {V: had} {S: the singer} {V: stepped} {K: onto the stage} {C: when} {S: the lights} {V: went out}.

      *Scarcely ... when* (baru saja ... ketika). *Scarcely* di awal → *had* + subject + V3.

      - **Arti:** Baru saja penyanyi itu naik ke panggung ketika lampu padam.
      - **Kosakata:** *scarcely* = baru saja · *step onto* = naik ke · *stage* = panggung · *go out* = padam
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: b07
    tier: B
    type: choice
    objective: so-neither
    prompt: So rare ____ that only a few specimens have ever been found.
    choices: ['is this fossil', 'this fossil is', 'this fossil', 'does this fossil']
    answer: A
    explanation: |
      **Kalimat lengkap:** {K: So rare} {V: is} {S: this fossil} [{C: that} {S: only a few specimens} {V: have ever been found}].

      *So + adjective* di awal → *be* + subject.

      - *this fossil is* → urutan biasa.
      - *this fossil* → tanpa verb.
      - *does this fossil* → *be* tidak memakai *does*.

      - **Arti:** Begitu langkanya fosil ini sehingga hanya sedikit spesimen yang pernah ditemukan.
      - **Kosakata:** *rare* = langka · *fossil* = fosil · *specimen* = spesimen, contoh
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - id: b08
    tier: B
    type: choice
    objective: only
    prompt: Only when the rain stopped ____ continue their journey.
    choices: ['the hikers could', 'the hikers can', 'can', 'could the hikers']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: Only when the rain stopped} {V: could} {S: the hikers} {V: continue} {O: their journey}.

      *Only when + clause* di awal → inversi terjadi di **clause utama**: *could the hikers*. Tense-nya mengikuti *stopped* (past) → *could*.

      - **Arti:** Baru ketika hujan berhenti para pendaki bisa melanjutkan perjalanan mereka.
      - **Kosakata:** *only when* = baru ketika · *hiker* = pendaki · *continue* = melanjutkan · *journey* = perjalanan
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - id: b09
    tier: B
    type: choice
    objective: negative
    prompt: Rarely ____ visitors allowed inside the inner chamber of the temple.
    choices: ['are', 'they are', 'do', 'have']
    answer: A
    explanation: |
      **Kalimat lengkap:** {K: Rarely} {V: are} {S: visitors} {V: allowed} {K: inside the inner chamber of the temple}.

      *Rarely* di awal → *be* + subject + V3 (pasif): *are visitors allowed*.

      - *they are* → subject ganda.
      - *do visitors allowed* / *have visitors allowed* → bentuk pasifnya rusak.

      - **Arti:** Jarang sekali pengunjung diizinkan masuk ke ruang dalam candi itu.
      - **Kosakata:** *rarely* = jarang · *visitor* = pengunjung · *inner chamber* = ruang dalam · *temple* = candi
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: b10
    tier: B
    type: choice
    objective: negative
    prompt: Under no circumstances ____ share your password with anyone.
    choices: ['you should', 'you do', 'do', 'should you']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: Under no circumstances} {V: should} {S: you} {V: share} {O: your password} {K: with anyone}.

      *Under no circumstances* (dalam keadaan apa pun tidak) adalah ungkapan negatif → modal + subject.

      - **Arti:** Dalam keadaan apa pun, jangan bagikan kata sandimu kepada siapa pun.
      - **Kosakata:** *under no circumstances* = dalam keadaan apa pun tidak · *share* = membagikan · *password* = kata sandi
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: b11
    tier: B
    type: choice
    objective: only
    prompt: Only in the last hundred years ____ the true age of the universe.
    choices: ['scientists have estimated', 'scientists estimating', 'have scientists estimated', 'estimated scientists']
    answer: C
    explanation: |
      **Kalimat lengkap:** {K: Only in the last hundred years} {V: have} {S: scientists} {V: estimated} {O: the true age of the universe}.

      *Only + keterangan waktu* → *have* + subject + V3.

      - **Arti:** Baru dalam seratus tahun terakhir para ilmuwan memperkirakan usia sebenarnya alam semesta.
      - **Kosakata:** *estimate* = memperkirakan · *true age* = usia sebenarnya · *universe* = alam semesta
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - id: b12
    tier: B
    type: choice
    objective: negative
    prompt: Nowhere else in the world ____ find Komodo dragons living in the wild.
    choices: ['you can', 'you could', 'can you', 'you do']
    answer: C
    explanation: |
      **Kalimat lengkap:** {K: Nowhere else in the world} {V: can} {S: you} {V: find} {O: Komodo dragons} {K: living in the wild}.

      *Nowhere* (tidak di mana pun) adalah kata negatif → modal + subject.

      - **Arti:** Tidak ada tempat lain di dunia di mana kamu bisa menemukan komodo yang hidup di alam liar.
      - **Kosakata:** *nowhere else* = tidak di tempat lain · *in the wild* = di alam liar
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: b13
    tier: B
    type: choice
    objective: so-neither
    prompt: He did not attend the meeting, and ____ his assistant.
    choices: ['so did', 'neither did', 'neither was', 'so was']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: He} {V: did not attend} {O: the meeting}, {C: and} neither {V: did} {S: his assistant}.

      Kalimat pertama negatif dengan *did* → **neither did**.

      - *so did* / *so was* → untuk kalimat positif.
      - *neither was* → auxiliary-nya harus *did*, bukan *was*.

      - **Arti:** Dia tidak menghadiri rapat, dan asistennya juga tidak.
      - **Kosakata:** *attend* = menghadiri · *assistant* = asisten
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - id: b14
    tier: B
    type: choice
    objective: negative
    prompt: Hardly had the plane landed ____ the passengers started to stand up.
    choices: ['than', 'when', 'that', 'then']
    answer: B
    explanation: |
      **Kalimat lengkap:** {K: Hardly} {V: had} {S: the plane} {V: landed} {C: when} {S: the passengers} {V: started} {O: to stand up}.

      Pasangan *Hardly ... when*. Ingat: *No sooner ... than*, tetapi *Hardly / Scarcely ... when*.

      - **Arti:** Baru saja pesawat mendarat ketika para penumpang mulai berdiri.
      - **Kosakata:** *land* = mendarat · *passenger* = penumpang · *stand up* = berdiri
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: b15
    tier: B
    type: choice
    objective: negative
    prompt: Little ____ that the small company would become a global brand.
    choices: ['did they know', 'they knew', 'they did know', 'knew they']
    answer: A
    explanation: |
      **Kalimat lengkap:** {K: Little} {V: did} {S: they} {V: know} {O: that the small company would become a global brand}.

      *Little* di awal (artinya "sama sekali tidak") berperilaku seperti kata negatif → *did they know*.

      - **Arti:** Mereka sama sekali tidak menyangka bahwa perusahaan kecil itu akan menjadi merek global.
      - **Kosakata:** *little did they know* = mereka sama sekali tidak tahu · *global brand* = merek global
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: b16
    tier: B
    type: choice
    style: error
    objective: negative
    prompt: 'Never [[before]] [[the city has]] [[experienced]] [[such]] heavy flooding.'
    answer: B
    explanation: |
      **Bedah kalimat:** {K: Never before} {X: the city has} experienced {O: such heavy flooding}.

      *Never before* di awal → harus dibalik: *has the city experienced*.

      - **Perbaikan:** {K: Never before} {V: has} {S: the city} {V: experienced} {O: such heavy flooding}.
      - **Arti:** Belum pernah sebelumnya kota itu mengalami banjir separah ini.
      - **Kosakata:** *never before* = belum pernah sebelumnya · *experience* = mengalami · *flooding* = banjir
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: b17
    tier: B
    type: choice
    style: error
    objective: only
    prompt: 'Only [[after]] the guests [[had left]] [[they cleaned]] the [[house]].'
    answer: C
    explanation: |
      **Bedah kalimat:** {K: Only after the guests had left} {X: they cleaned} the house.

      *Only after + clause* di awal → clause utama harus dibalik: *did they clean*.

      - **Perbaikan:** {K: Only after the guests had left} {V: did} {S: they} {V: clean} {O: the house}.
      - **Arti:** Baru setelah para tamu pergi mereka membersihkan rumah.
      - **Kosakata:** *guest* = tamu · *clean* = membersihkan
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - id: b18
    tier: B
    type: choice
    style: error
    objective: negative
    prompt: '[[Not until]] she [[read]] the letter [[she understood]] the [[situation]].'
    answer: C
    explanation: |
      **Bedah kalimat:** {K: Not until she read the letter} {X: she understood} the situation.

      *Not until* di awal → clause utama dibalik: *did she understand*.

      - **Perbaikan:** {K: Not until she read the letter} {V: did} {S: she} {V: understand} {O: the situation}.
      - **Arti:** Baru setelah membaca surat itu dia memahami situasinya.
      - **Kosakata:** *understand* = memahami · *situation* = situasi
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: b19
    tier: B
    type: choice
    style: error
    objective: negative
    prompt: 'Rarely [[does]] the [[museum]] [[opens]] on [[Mondays]].'
    answer: C
    explanation: |
      **Bedah kalimat:** {K: Rarely} {V: does} {S: the museum} {X: opens} {K: on Mondays}.

      Setelah *does*, verb kembali ke **V1 tanpa -s**: *open*. Tanda -s sudah dibawa oleh *does*.

      - **Perbaikan:** {K: Rarely} {V: does} {S: the museum} {V: open} {K: on Mondays}.
      - **Arti:** Museum itu jarang buka pada hari Senin.
      - **Kosakata:** *rarely* = jarang · *open* = buka · *Monday* = Senin
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: b20
    tier: B
    type: choice
    style: error
    objective: place
    prompt: 'In the [[middle]] of the lake [[lie]] a small [[island]] [[covered]] with trees.'
    answer: B
    explanation: |
      **Bedah kalimat:** {K: In the middle of the lake} {X: lie} {S: a small island} {K: covered with trees}.

      Di inversi tempat, subject ada **setelah** verb: *a small island* (tunggal). Verb harus *lies*.

      - **Perbaikan:** {K: In the middle of the lake} {V: lies} {S: a small island} {K: covered with trees}.
      - **Arti:** Di tengah danau itu terdapat sebuah pulau kecil yang ditumbuhi pepohonan.
      - **Kosakata:** *middle* = tengah · *lake* = danau · *lie* = terletak · *covered with* = tertutup oleh
    source: https://en.wikipedia.org/wiki/Locative_inversion
  - id: b21
    tier: B
    type: choice
    style: error
    objective: so-neither
    prompt: 'I [[have]] never been to Bali, and [[so]] [[has]] [[my brother]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: I} {V: have never been} {K: to Bali}, {C: and} {X: so} {V: has} {S: my brother}.

      Kalimat pertama **negatif** (*never*), jadi pakai *neither*, bukan *so*.

      - **Perbaikan:** … {C: and} neither {V: has} {S: my brother}.
      - **Arti:** Aku belum pernah ke Bali, dan kakakku juga belum.
      - **Kosakata:** *have been to* = pernah ke · *neither has he* = dia juga belum
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - id: b22
    tier: B
    type: choice
    style: error
    objective: negative
    prompt: 'No sooner [[had]] we [[arrived]] [[when]] the [[concert]] began.'
    answer: C
    explanation: |
      **Bedah kalimat:** {K: No sooner} {V: had} {S: we} {V: arrived} {X: when} {S: the concert} {V: began}.

      *No sooner* berpasangan dengan **than**, bukan *when*.

      - **Perbaikan:** … {C: than} {S: the concert} {V: began}.
      - **Arti:** Baru saja kami tiba, konsernya dimulai.
      - **Kosakata:** *no sooner ... than* = baru saja ... ketika · *arrive* = tiba · *begin* (V2 *began*) = mulai
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: b23
    tier: B
    type: choice
    style: error
    objective: so-neither
    prompt: 'So [[difficult]] [[the questions were]] that [[nobody]] [[finished]] on time.'
    answer: B
    explanation: |
      **Bedah kalimat:** {K: So difficult} {X: the questions were} [{C: that} {S: nobody} {V: finished} {K: on time}].

      *So + adjective* di awal → *were the questions*.

      - **Perbaikan:** {K: So difficult} {V: were} {S: the questions} [{C: that} …].
      - **Arti:** Begitu sulitnya soal-soal itu sehingga tidak ada yang selesai tepat waktu.
      - **Kosakata:** *difficult* = sulit · *nobody* = tidak seorang pun · *on time* = tepat waktu
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - id: b24
    tier: B
    type: choice
    style: error
    objective: negative
    prompt: 'Not only [[the price is]] [[high]], but [[the quality]] is [[also]] poor.'
    answer: A
    explanation: |
      **Bedah kalimat:** {C: Not only} {X: the price is} high, {C: but} {S: the quality} {V: is} {K: also} {O: poor}.

      *Not only* di **awal kalimat** → clause pertama dibalik: *is the price high*. Clause kedua (setelah *but*) tetap biasa.

      - **Perbaikan:** {C: Not only} {V: is} {S: the price} {O: high}, {C: but} {S: the quality} {V: is} {K: also} {O: poor}.
      - **Arti:** Tidak hanya harganya mahal, kualitasnya juga buruk.
      - **Kosakata:** *price* = harga · *quality* = kualitas · *poor* = buruk
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: b25
    tier: B
    type: choice
    style: error
    objective: only
    prompt: 'Only recently [[scientists have]] [[discovered]] [[how]] [[the]] virus spreads.'
    answer: A
    explanation: |
      **Bedah kalimat:** {K: Only recently} {X: scientists have} discovered [{C: how} {S: the virus} {V: spreads}].

      *Only recently* (baru-baru ini saja) di awal → inversi: *have scientists discovered*. Bagian *how the virus spreads* adalah noun clause, jadi urutannya tetap biasa.

      - **Perbaikan:** {K: Only recently} {V: have} {S: scientists} {V: discovered} [{C: how} {S: the virus} {V: spreads}].
      - **Arti:** Baru belakangan ini para ilmuwan menemukan bagaimana virus itu menyebar.
      - **Kosakata:** *only recently* = baru belakangan ini · *discover* = menemukan · *virus* = virus · *spread* = menyebar
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion

  # ---------------------------------------------------------------- Tier C: kalimat panjang & jebakan
  - id: c01
    tier: C
    type: choice
    objective: only
    prompt: Only after Galileo improved the telescope ____ the moons of Jupiter.
    choices: ['astronomers could observe', 'astronomers observing', 'could astronomers observe', 'observed astronomers']
    answer: C
    explanation: |
      **Kalimat lengkap:** {K: Only after Galileo improved the telescope} {V: could} {S: astronomers} {V: observe} {O: the moons of Jupiter}.

      *Only after + clause* di awal → clause **utama** dibalik: *could astronomers observe*. Clause *after Galileo improved* tetap biasa.

      - *astronomers could observe* → tidak dibalik.
      - *astronomers observing* → tanpa verb utama.
      - *observed astronomers* → verb biasa tidak boleh dipindah ke depan subject.

      - **Arti:** Baru setelah Galileo menyempurnakan teleskop, para astronom dapat mengamati bulan-bulan Jupiter.
      - **Kosakata:** *improve* = menyempurnakan · *telescope* = teleskop · *astronomer* = astronom · *observe* = mengamati · *moon* = bulan (satelit)
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - id: c02
    tier: C
    type: choice
    style: error
    objective: negative
    prompt: 'Not [[until]] the 1990s [[scientists were]] able to confirm that planets [[exist]] outside our [[solar system]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {K: Not until the 1990s} {X: scientists were} able {O: to confirm that planets exist outside our solar system}.

      *Not until* di awal → clause utama dibalik: *were scientists able*. *exist* ada di dalam noun clause (*that planets exist*), jadi urutannya biasa.

      - **Perbaikan:** {K: Not until the 1990s} {V: were} {S: scientists} {O: able} …
      - **Arti:** Baru pada tahun 1990-an para ilmuwan dapat memastikan bahwa ada planet di luar tata surya kita.
      - **Kosakata:** *be able to* = dapat · *confirm* = memastikan · *exist* = ada · *solar system* = tata surya
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: c03
    tier: C
    type: choice
    objective: place
    prompt: Among the most famous works of Indonesian literature ____ the Buru Quartet, written by Pramoedya Ananta Toer.
    choices: ['is', 'are', 'it is', 'does']
    answer: A
    explanation: |
      **Kalimat lengkap:** {K: Among the most famous works of Indonesian literature} {V: is} {S: the Buru Quartet}, {K: written by Pramoedya Ananta Toer}.

      Keterangan di awal → verb + subject. Subject-nya ada **setelah** verb: *the Buru Quartet* (satu karya, tunggal) → *is*. Jangan terkecoh oleh *works* (jamak), karena kata itu ada di dalam keterangan.

      - *are* → terkecoh oleh *works*.
      - *it is* → subject ganda.
      - *does* → inversi tempat tidak memakai *does*.

      - **Arti:** Di antara karya sastra Indonesia yang paling terkenal adalah Tetralogi Buru, yang ditulis oleh Pramoedya Ananta Toer.
      - **Kosakata:** *among* = di antara · *work* = karya · *literature* = sastra · *quartet* = tetralogi, empat serangkai
    source: https://en.wikipedia.org/wiki/Locative_inversion
  - id: c04
    tier: C
    type: choice
    style: error
    objective: negative
    prompt: 'Hardly [[had]] the researchers [[published]] their findings [[than]] other scientists [[began]] to question them.'
    answer: C
    explanation: |
      **Bedah kalimat:** {K: Hardly} {V: had} {S: the researchers} {V: published} {O: their findings} {X: than} {S: other scientists} {V: began} {O: to question them}.

      *Hardly* berpasangan dengan **when**, bukan *than*. *than* adalah pasangan *No sooner*.

      - **Perbaikan:** … {O: their findings} {C: when} {S: other scientists} {V: began} …
      - **Arti:** Baru saja para peneliti menerbitkan temuan mereka ketika ilmuwan lain mulai mempertanyakannya.
      - **Kosakata:** *publish* = menerbitkan · *findings* = temuan · *question* = mempertanyakan
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: c05
    tier: C
    type: choice
    objective: so-neither
    prompt: So successful ____ that it was expanded to twelve more cities.
    choices: ['the program was', 'the program', 'did the program', 'was the program']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: So successful} {V: was} {S: the program} [{C: that} {S: it} {V: was expanded} {K: to twelve more cities}].

      *So + adjective* di awal → *be* + subject: *was the program*.

      - *the program was* → tidak dibalik.
      - *the program* → tanpa verb.
      - *did the program* → *be* tidak memakai *did*.

      - **Arti:** Begitu suksesnya program itu sehingga diperluas ke dua belas kota lagi.
      - **Kosakata:** *successful* = sukses · *expand* = memperluas · *more* = lagi, tambahan
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - id: c06
    tier: C
    type: choice
    style: error
    objective: negative
    prompt: 'Seldom [[have]] a [[single]] species [[caused]] so much damage to [[an]] ecosystem.'
    answer: A
    explanation: |
      **Bedah kalimat:** {K: Seldom} {X: have} {S: a single species} {V: caused} {O: so much damage} {K: to an ecosystem}.

      Inversinya sudah benar, tapi auxiliary harus **cocok dengan subject** yang ada di belakangnya: *a single species* (tunggal) → *has*.

      - **Perbaikan:** {K: Seldom} {V: has} {S: a single species} {V: caused} …
      - **Arti:** Jarang sekali satu spesies saja menyebabkan kerusakan sebesar itu pada suatu ekosistem.
      - **Kosakata:** *single* = satu saja · *species* = spesies · *cause* = menyebabkan · *damage* = kerusakan · *ecosystem* = ekosistem
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: c07
    tier: C
    type: choice
    objective: negative
    prompt: Not only ____ more energy-efficient, but they also last much longer.
    choices: ['LED lamps are', 'LED lamps', 'are LED lamps', 'do LED lamps']
    answer: C
    explanation: |
      **Kalimat lengkap:** {C: Not only} {V: are} {S: LED lamps} {O: more energy-efficient}, {C: but} {S: they} {K: also} {V: last} {K: much longer}.

      *Not only* di awal → *be* + subject: *are LED lamps*.

      - *LED lamps are* → tidak dibalik.
      - *LED lamps* → tanpa verb.
      - *do LED lamps* → *be* tidak memakai *do*.

      - **Arti:** Lampu LED tidak hanya lebih hemat energi, tetapi juga jauh lebih awet.
      - **Kosakata:** *energy-efficient* = hemat energi · *last* = bertahan, awet · *much longer* = jauh lebih lama
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: c08
    tier: C
    type: choice
    objective: place
    prompt: At the top of the list of endangered species in Indonesia ____ the Javan rhinoceros and the Sumatran tiger.
    choices: ['is', 'are', 'it is', 'they are']
    answer: B
    explanation: |
      **Kalimat lengkap:** {K: At the top of the list of endangered species in Indonesia} {V: are} {S: the Javan rhinoceros and the Sumatran tiger}.

      Inversi tempat: subject ada **setelah** verb, yaitu dua hewan yang dihubungkan *and* (jamak) → *are*.

      - *is* → terkecoh oleh *the top* / *the list*.
      - *it is* / *they are* → subject ganda.

      - **Arti:** Di urutan teratas daftar spesies terancam punah di Indonesia ada badak jawa dan harimau sumatra.
      - **Kosakata:** *top* = puncak, teratas · *endangered species* = spesies terancam punah · *rhinoceros* = badak · *tiger* = harimau
    source: https://en.wikipedia.org/wiki/Locative_inversion
  - id: c09
    tier: C
    type: choice
    style: error
    objective: only
    prompt: 'Only [[by]] reducing emissions [[the world can]] [[slow]] the rate of [[global]] warming.'
    answer: B
    explanation: |
      **Bedah kalimat:** {K: Only by reducing emissions} {X: the world can} slow {O: the rate of global warming}.

      *Only by ...* di awal → *can the world slow*.

      - **Perbaikan:** {K: Only by reducing emissions} {V: can} {S: the world} {V: slow} {O: the rate of global warming}.
      - **Arti:** Hanya dengan mengurangi emisi dunia dapat memperlambat laju pemanasan global.
      - **Kosakata:** *reduce* = mengurangi · *emission* = emisi · *slow* = memperlambat · *rate* = laju · *global warming* = pemanasan global
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - id: c10
    tier: C
    type: choice
    objective: negative
    prompt: Under no circumstances ____ allowed to feed the animals in the national park.
    choices: ['visitors are', 'visitors', 'do visitors', 'are visitors']
    answer: D
    explanation: |
      **Kalimat lengkap:** {K: Under no circumstances} {V: are} {S: visitors} {V: allowed} {O: to feed the animals} {K: in the national park}.

      Ungkapan negatif di awal + pasif → *are visitors allowed*.

      - *visitors are* → tidak dibalik.
      - *visitors* → tanpa verb.
      - *do visitors allowed* → bentuk pasif rusak.

      - **Arti:** Dalam keadaan apa pun, pengunjung tidak diizinkan memberi makan hewan di taman nasional.
      - **Kosakata:** *under no circumstances* = dalam keadaan apa pun tidak · *feed* = memberi makan · *national park* = taman nasional
    source: https://en.wikipedia.org/wiki/Negative_inversion
  - id: c11
    tier: C
    type: choice
    style: error
    objective: so-neither
    prompt: 'The old library has [[never]] [[been]] renovated, and [[neither]] [[the museum has]].'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The old library} {V: has never been renovated}, {C: and} neither {X: the museum has}.

      Setelah *neither*, urutannya dibalik: *neither has the museum*.

      - **Perbaikan:** … {C: and} neither {V: has} {S: the museum}.
      - **Arti:** Perpustakaan lama itu belum pernah direnovasi, dan museumnya juga belum.
      - **Kosakata:** *renovate* = merenovasi · *neither has* = ... juga belum
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion
  - id: c12
    tier: C
    type: choice
    objective: conditional-inv
    prompt: Had the warning ____ earlier, many lives could have been saved.
    choices: ['been issued', 'issued', 'be issued', 'was issued']
    answer: A
    explanation: |
      **Kalimat lengkap:** {V: Had} {S: the warning} {V: been issued} {K: earlier}, {S: many lives} {V: could have been saved}.

      *Had the warning ...* = *If the warning had been issued* (conditional tipe 3 dengan inversi). Peringatan **dikeluarkan** (pasif) → *had + been + V3*.

      - *issued* → *had issued* berarti peringatan itu yang mengeluarkan sesuatu.
      - *be issued* / *was issued* → bentuk tidak cocok setelah *had*.

      - **Arti:** Seandainya peringatan itu dikeluarkan lebih awal, banyak nyawa bisa diselamatkan.
      - **Kosakata:** *warning* = peringatan · *issue* = mengeluarkan · *life* (jamak *lives*) = nyawa · *save* = menyelamatkan
    source: https://en.wikipedia.org/wiki/Subject%E2%80%93auxiliary_inversion

---

# Inversion

**Inversion** artinya urutan subject dan verb **dibalik**, mirip pertanyaan, padahal kalimatnya
bukan pertanyaan. Di BEPT, polanya muncul di soal Structure dengan pilihan yang hampir sama, hanya
urutannya yang berbeda (*we have* vs *have we*). Kuncinya: kenali **pemicu** inversinya.

```text
Biasa:     I        have   never  seen  such a view.
Inversi:   Never    have   I            seen  such a view.
                    ↑aux   ↑S
```

| Label | Di modul ini dipakai untuk |
|---|---|
| {S: S} | Subject |
| {V: V} | Verb / auxiliary (dipisah kalau auxiliary-nya pindah ke depan) |
| {O: O} | Object / pelengkap |
| {K: K} | Pemicu inversi dan keterangan (*Never, Only after..., In the corner*) |
| {C: C} | Connector |
| {X: X} | Bagian yang salah |

## Di BEPT muncul seperti ini

**Structure:**

> Not until the 20th century ____ allowed to vote in most countries.
>
> (A) women were · (B) women did · (C) did women be · (D) were women

{K: Not until the 20th century} {V: were} {S: women} {V: allowed} {O: to vote} {K: in most countries}.

*Not until* di awal kalimat memicu inversi. Jawabannya **(D) were women**.

*Arti: Baru pada abad ke-20 perempuan diizinkan memberikan suara di sebagian besar negara.*

**Written Expression:**

> Rarely *does* (A) the *museum* (B) *opens* (C) on *Mondays* (D).

{K: Rarely} {V: does} {S: the museum} {X: opens} {K: on Mondays}.

Setelah *does*, verb kembali ke V1: *open*. Jawabannya **(C)**.

*Arti: Museum itu jarang buka pada hari Senin.*

## Cara membalik

| Verb asli | Inversi | Contoh |
|---|---|---|
| ada auxiliary (*have, can, will, is*) | auxiliary pindah ke depan S | Never **have I** seen ... |
| *be* sebagai verb utama | *be* pindah ke depan S | Rarely **is she** late. |
| verb biasa (V1 / V2) | tambah **do / does / did** + S + V1 | Seldom **does he eat** meat. · Not until then **did I understand**. |

> [!WARNING]
> Setelah *do / does / did*, verb kembali ke **V1 tanpa -s, tanpa -ed**:
> ❌ *does the museum opens* · ❌ *did they cleaned* → ✅ *does ... open* · ✅ *did ... clean*

## Pemicu 1: kata negatif atau terbatas di awal

| Pemicu | Arti | Contoh |
|---|---|---|
| Never (before) | tidak pernah | **Never have I seen** such a crowd. |
| Seldom / Rarely | jarang | **Rarely is she** late. |
| Hardly / Scarcely ... **when** | baru saja ... ketika | **Hardly had I left** when it rained. |
| No sooner ... **than** | baru saja ... ketika | **No sooner had we arrived** than it began. |
| Not until ... | baru setelah / baru pada | **Not until he lost his job did he realize** ... |
| Not only ... but also | tidak hanya ... | **Not only did she pass**, but she also ... |
| At no time / Under no circumstances | sama sekali tidak | **Under no circumstances should you** share it. |
| Nowhere | tidak di mana pun | **Nowhere else can you** find Komodo dragons. |
| Little | sama sekali tidak (tahu) | **Little did they know** that ... |

> [!TIP]
> Hafalkan pasangannya: **No sooner → than** · **Hardly / Scarcely → when**.
> Pasangan yang tertukar adalah jebakan favorit di Written Expression.

## Pemicu 2: Only + keterangan di awal

| Pola | Contoh | Arti |
|---|---|---|
| Only after + ... | **Only after the meeting did we learn** the truth. | Baru setelah rapat kami tahu kebenarannya. |
| Only when + clause | **Only when the rain stopped could the hikers** continue. | Baru ketika hujan berhenti para pendaki bisa melanjutkan. |
| Only by + V-ing | **Only by working together can we** solve this. | Hanya dengan bekerja sama kita bisa menyelesaikannya. |
| Only in / Only recently | **Only recently have scientists** discovered ... | Baru belakangan ini ilmuwan menemukan ... |

Kalau *Only after / Only when* diikuti clause, inversinya terjadi di **clause utama**, bukan di
clause *when/after*.

## Pemicu 3: keterangan tempat di awal

Keterangan tempat atau arah + verb (biasanya *be, stand, lie, sit, come, run*) + **subject noun**.
**Tidak memakai do / does / did.**

| Contoh | Arti |
|---|---|
| {K: On the hill} {V: stands} {S: an old castle}. | Di atas bukit berdiri kastil tua. |
| {K: In the middle of the lake} {V: lies} {S: a small island}. | Di tengah danau terdapat pulau kecil. |
| {K: Here} {V: comes} {S: the bus}. | Itu dia busnya datang. |

> [!WARNING]
> Di inversi tempat, **subject ada di belakang verb**. Cocokkan verb dengan noun **setelahnya**,
> bukan dengan noun di keterangan:
> *In the middle of the lake **lies** a small island* (bukan *lie*).

## Pemicu 4: so / neither / nor, dan So + adjective

| Pola | Contoh | Arti |
|---|---|---|
| positif, **and so** + aux + S | I like coffee, and **so does** my sister. | ... dan kakakku juga. |
| negatif, **and neither** + aux + S | He can't swim, and **neither can** I. | ... dan aku juga tidak. |
| negatif, **nor** + aux + S | He didn't call, **nor did** he write. | ... dan juga tidak menulis. |
| **So** + adj + be + S + that | **So rare is this fossil** that ... | Begitu langkanya fosil ini sehingga ... |

## Pemicu 5: conditional tanpa if

*if* dibuang, auxiliary-nya pindah ke depan (lihat juga modul Adverb Clause):

| Biasa | Inversi | Arti |
|---|---|---|
| If the warning **had been** issued, ... | **Had the warning been** issued, ... | Seandainya peringatan dikeluarkan ... |
| If I **were** you, ... | **Were I** you, ... | Seandainya aku jadi kamu ... |
| If you **should** need help, ... | **Should you** need help, ... | Jika Anda memerlukan bantuan ... |

## Kapan TIDAK dibalik

| Situasi | Contoh |
|---|---|
| Kata negatif di **tengah** kalimat | We have **never** seen such a crowd. |
| *Only* menempel pada **subject** | **Only John** knows the answer. |
| Di dalam noun clause | Only recently have scientists discovered **how the virus spreads**. |
| Inversi tempat dengan subject **pronoun** | Here **it comes**. (bukan *Here comes it*) |

## Alur mengerjakan soal

```mermaid
flowchart TD
  A["Lihat awal kalimat"] --> B{"Never / Seldom / Rarely / Hardly / Not until / Only + keterangan / Not only?"}
  B -->|ya| C["Pilih aux + S + V (did / have / can + S)"]
  B -->|tidak| D{"Keterangan tempat di awal?"}
  D -->|ya| E["Pilih V + S noun, tanpa do/does/did"]
  D -->|tidak| F{"So + adj di awal, atau so / neither di tengah?"}
  F -->|ya| G["be/aux + S"]
  F -->|tidak| H["Urutan biasa: S + V"]
```

## Ringkasan satu layar

| Cek | Aturan |
|---|---|
| Pemicu negatif | Never, Seldom, Rarely, Hardly, Scarcely, No sooner, Not until, Not only, At no time, Nowhere, Little |
| Only | Only after / when / by / in / recently + ... → inversi di clause utama |
| Cara membalik | aux + S + V · be + S · do/does/did + S + **V1** |
| Pasangan | No sooner ... **than** · Hardly / Scarcely ... **when** |
| Tempat | keterangan tempat + V + S (tanpa do), verb cocok dengan S di belakangnya |
| so / neither | positif → so + aux + S · negatif → neither / nor + aux + S |
| Conditional | Had + S + V3 · Were + S · Should + S + V1 |
| Tidak dibalik | negatif di tengah · Only + subject · di dalam noun clause |

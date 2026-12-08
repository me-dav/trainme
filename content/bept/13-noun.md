---
format: 1
id: bept-noun
course:
  slug: bept
  title: BEPT
  description: Persiapan Brawijaya English Proficiency Test (format TOEFL ITP) — Structure & Written Expression, Reading, Listening.
title: 'Noun: Countable, Plural & Bentuk Kata'
summary: 'Noun bisa dihitung dan tidak bisa dihitung (many/much, few/little), jamak tak beraturan (children, phenomena, criteria), quantifier + tunggal/jamak, a five-year plan, dan memilih bentuk noun yang benar (decision, not decide).'
order: 13
version: 1
status: draft
updated: '2026-12-08'
quiz:
  A: 15
  B: 10
  C: 7
objectives:
  - id: count-noncount
    text: 'Countable vs uncountable: many/much, few/little, a number of/an amount of; information, equipment, advice tidak jamak'
  - id: plural
    text: 'Jamak tak beraturan: children, women, teeth, phenomena, criteria, data, species'
  - id: quantifier
    text: 'each/every/another + tunggal, one of/several/both + jamak'
  - id: noun-form
    text: 'Memilih bentuk noun (decision, development, happiness) dan noun orang vs benda (economist vs economy)'
  - id: compound
    text: 'Number + noun sebagai adjective tetap tunggal: a five-year plan, a ten-dollar bill'
sources:
  - title: ETS — TOEFL ITP Test Content (Structure and Written Expression)
    url: https://www.ets.org/toefl/itp/test-content.html
  - title: Purdue OWL — Count and Noncount Nouns
    url: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/index.html
  - title: Purdue OWL — Plurals, Articles, and Quantity Words
    url: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - title: Wikipedia — English plurals
    url: https://en.wikipedia.org/wiki/English_plurals
questions:
  # ---------------------------------------------------------------- Tier A: mengenali pola
  - id: a01
    tier: A
    type: choice
    objective: count-noncount
    prompt: How ____ students are in your class?
    choices: ['many', 'much']
    answer: A
    explanation: |
      **Kalimat lengkap:** {K: How many} {S: students} {V: are} {K: in your class}?

      *students* bisa dihitung (jamak) → **many**.

      - *much* → untuk noun yang tidak bisa dihitung (*much water*).

      - **Arti:** Ada berapa banyak siswa di kelasmu?
      - **Kosakata:** *how many* = berapa banyak (bisa dihitung) · *student* = siswa
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: a02
    tier: A
    type: choice
    objective: count-noncount
    prompt: We don't have ____ time left.
    choices: ['many', 'much']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: We} {V: don't have} {O: much time} {K: left}.

      *time* (waktu) di sini tidak bisa dihitung → **much**.

      - *many* → untuk noun jamak (*many times* = berkali-kali).

      - **Arti:** Kita tidak punya banyak waktu tersisa.
      - **Kosakata:** *much* = banyak (tidak bisa dihitung) · *left* = tersisa
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: a03
    tier: A
    type: choice
    objective: plural
    prompt: The ____ are playing in the park.
    choices: ['children', 'childs']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The children} {V: are playing} {K: in the park}.

      Jamak tak beraturan: **child → children**.

      - *childs* → bentuk yang tidak ada.

      - **Arti:** Anak-anak sedang bermain di taman.
      - **Kosakata:** *child* (jamak *children*) = anak · *park* = taman
    source: https://en.wikipedia.org/wiki/English_plurals
  - id: a04
    tier: A
    type: choice
    objective: count-noncount
    prompt: Can you give me some ____?
    choices: ['advices', 'advice']
    answer: B
    explanation: |
      **Kalimat lengkap:** {V: Can} {S: you} {V: give} {O: me} {O: some advice}?

      *advice* (nasihat) **tidak bisa dihitung**, jadi tidak pernah diberi -s. Untuk menghitungnya: *a piece of advice*.

      - *advices* → bentuk yang tidak ada.

      - **Arti:** Bisakah kamu memberiku beberapa nasihat?
      - **Kosakata:** *advice* = nasihat · *a piece of advice* = satu nasihat
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/index.html
  - id: a05
    tier: A
    type: choice
    objective: quantifier
    prompt: Each ____ has a different opinion.
    choices: ['students', 'of student', 'student', 'the students']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: Each student} {V: has} {O: a different opinion}.

      **each / every** + noun **tunggal**.

      - *students* → jamak.
      - *of student* → *each of* harus diikuti *the + jamak* (*each of the students*).
      - *the students* → *each the* tidak gramatikal.

      - **Arti:** Setiap siswa punya pendapat yang berbeda.
      - **Kosakata:** *each* = setiap · *opinion* = pendapat · *different* = berbeda
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: a06
    tier: A
    type: choice
    objective: quantifier
    prompt: She is one of the best ____ in the company.
    choices: ['engineer', 'engineering', 'an engineer', 'engineers']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: She} {V: is} {O: one of the best engineers} {K: in the company}.

      **one of the + noun jamak**: salah satu dari banyak insinyur.

      - *engineer* / *an engineer* → tunggal.
      - *engineering* → bidang ilmu, bukan orang.

      - **Arti:** Dia adalah salah satu insinyur terbaik di perusahaan itu.
      - **Kosakata:** *one of* = salah satu · *engineer* = insinyur · *company* = perusahaan
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: a07
    tier: A
    type: choice
    objective: compound
    prompt: The company announced a ____ plan.
    choices: ['five-years', 'five years', 'five-year', 'five-years-old']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The company} {V: announced} {O: a five-year plan}.

      Angka + noun yang berfungsi sebagai **adjective** (di depan noun lain) memakai tanda hubung dan **tetap tunggal**: *five-year*.

      - *five-years* / *five-years-old* → noun di posisi adjective tidak diberi -s.
      - *five years* → tanpa tanda hubung, bukan adjective.

      - **Arti:** Perusahaan itu mengumumkan rencana lima tahun.
      - **Kosakata:** *announce* = mengumumkan · *plan* = rencana
    source: https://en.wikipedia.org/wiki/English_plurals
  - id: a08
    tier: A
    type: choice
    objective: noun-form
    prompt: The ____ of the new hospital took three years.
    choices: ['construct', 'constructive', 'constructed', 'construction']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The construction of the new hospital} {V: took} {O: three years}.

      Setelah *the* dan sebelum *of* → posisi **noun**: *construction*.

      - *construct* → verb. *constructive* → adjective. *constructed* → V3.

      - **Arti:** Pembangunan rumah sakit baru itu memakan waktu tiga tahun.
      - **Kosakata:** *construction* = pembangunan · *hospital* = rumah sakit · *take* (V2 *took*) = memakan waktu
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: a09
    tier: A
    type: choice
    objective: count-noncount
    prompt: There is very ____ water in the bottle.
    choices: ['little', 'few', 'many', 'a few']
    answer: A
    explanation: |
      **Kalimat lengkap:** {K: There} {V: is} {S: very little water} {K: in the bottle}.

      *water* tidak bisa dihitung → **little** (sedikit).

      - *few* / *a few* / *many* → untuk noun yang bisa dihitung.

      - **Arti:** Hanya ada sedikit sekali air di botol itu.
      - **Kosakata:** *little* = sedikit (tidak bisa dihitung) · *bottle* = botol
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: a10
    tier: A
    type: choice
    objective: plural
    prompt: I need to brush my ____.
    choices: ['tooths', 'teeth', 'teeths', 'toothes']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: I} {V: need} {O: to brush my teeth}.

      Jamak tak beraturan: **tooth → teeth** (seperti *foot → feet*).

      - *tooths* / *teeths* / *toothes* → bentuk yang tidak ada.

      - **Arti:** Aku perlu menyikat gigi.
      - **Kosakata:** *tooth* (jamak *teeth*) = gigi · *brush* = menyikat
    source: https://en.wikipedia.org/wiki/English_plurals
  - id: a11
    tier: A
    type: choice
    objective: count-noncount
    prompt: The office bought new ____ last month.
    choices: ['furnitures', 'a furniture', 'furniture', 'many furniture']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The office} {V: bought} {O: new furniture} {K: last month}.

      *furniture* (perabot) tidak bisa dihitung → tanpa -s, tanpa *a*, tanpa *many*.

      - *furnitures* / *a furniture* / *many furniture* → memperlakukannya sebagai countable.

      - **Arti:** Kantor itu membeli perabot baru bulan lalu.
      - **Kosakata:** *furniture* = perabot · *last month* = bulan lalu
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/index.html
  - id: a12
    tier: A
    type: choice
    objective: noun-form
    prompt: His ____ to study abroad surprised everyone.
    choices: ['decide', 'decisive', 'decided', 'decision']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: His decision to study abroad} {V: surprised} {O: everyone}.

      Setelah possessive (*His*) → **noun**: *decision*.

      - *decide* → verb. *decisive* → adjective. *decided* → V2/V3.

      - **Arti:** Keputusannya untuk kuliah di luar negeri mengejutkan semua orang.
      - **Kosakata:** *decision* = keputusan · *study abroad* = kuliah di luar negeri · *surprise* = mengejutkan
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: a13
    tier: A
    type: choice
    objective: quantifier
    prompt: Several ____ were damaged in the flood.
    choices: ['houses', 'house', 'a house', 'housing']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Several houses} {V: were damaged} {K: in the flood}.

      **several** (beberapa) + noun **jamak**.

      - *house* / *a house* → tunggal.
      - *housing* → perumahan (uncountable), tidak cocok dengan *several*.

      - **Arti:** Beberapa rumah rusak akibat banjir.
      - **Kosakata:** *several* = beberapa · *damage* = merusak · *flood* = banjir
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: a14
    tier: A
    type: choice
    objective: noun-form
    prompt: My uncle is an ____ who works at the central bank.
    choices: ['economy', 'economist', 'economic', 'economical']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: My uncle} {V: is} {O: an economist} [{C: who} {V: works} {K: at the central bank}].

      Pamanku adalah **orang** → noun orang: *economist* (ahli ekonomi).

      - *economy* → noun benda (perekonomian).
      - *economic* / *economical* → adjective.

      - **Arti:** Pamanku adalah seorang ekonom yang bekerja di bank sentral.
      - **Kosakata:** *uncle* = paman · *economist* = ekonom · *central bank* = bank sentral
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: a15
    tier: A
    type: choice
    objective: count-noncount
    prompt: Mana yang **tidak bisa dihitung** (uncountable)?
    choices: ['chair', 'book', 'information', 'idea']
    answer: C
    explanation: |
      *information* tidak bisa dihitung: tidak ada *informations*, dan tidak ada *an information*. Untuk menghitungnya: *a piece of information*.

      Uncountable lain yang sering muncul: *advice, equipment, furniture, luggage, research, knowledge, homework, news*.

      - {S: The website} {V: provides} {O: useful information}.

      - **Arti:** Situs web itu menyediakan informasi yang berguna.
      - **Kosakata:** *provide* = menyediakan · *useful* = berguna · *information* = informasi
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/index.html
  - id: a16
    tier: A
    type: choice
    objective: plural
    prompt: Bentuk jamak dari *woman* adalah ...
    choices: ['womans', 'womens', 'woman', 'women']
    answer: D
    explanation: |
      Jamak tak beraturan: **man → men**, **woman → women**.

      - {S: Three women} {V: won} {O: the award}.

      - **Arti:** Tiga perempuan memenangkan penghargaan itu.
      - **Kosakata:** *woman* (jamak *women*) = perempuan · *win* (V2 *won*) = memenangkan · *award* = penghargaan
    source: https://en.wikipedia.org/wiki/English_plurals
  - id: a17
    tier: A
    type: choice
    objective: count-noncount
    prompt: Only a ____ people came to the meeting.
    choices: ['few', 'little', 'much', 'less']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Only a few people} {V: came} {K: to the meeting}.

      *people* jamak (bisa dihitung) → **a few** (beberapa).

      - *little* / *much* / *less* → untuk noun yang tidak bisa dihitung.

      - **Arti:** Hanya beberapa orang yang datang ke rapat.
      - **Kosakata:** *a few* = beberapa · *people* = orang-orang · *meeting* = rapat
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: a18
    tier: A
    type: choice
    objective: quantifier
    prompt: 'Diagnosis kalimat ini: *Every students must bring a pen.*'
    choices: ['Sudah benar', 'Every + tunggal: students harus student', 'Kurang verb', 'Kurang object']
    answer: B
    explanation: |
      **Bedah kalimat:** {S: Every {X: students}} {V: must bring} {O: a pen}.

      *every* selalu diikuti noun **tunggal**.

      - **Perbaikan:** {S: Every student} {V: must bring} {O: a pen}.
      - **Arti:** Setiap siswa harus membawa pulpen.
      - **Kosakata:** *every* = setiap · *bring* = membawa · *pen* = pulpen
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: a19
    tier: A
    type: choice
    objective: compound
    prompt: She paid with a ____ bill.
    choices: ['ten-dollars', 'ten dollars', 'ten-dollar', 'tens-dollar']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: She} {V: paid} {K: with a ten-dollar bill}.

      Angka + noun di depan noun lain → pakai tanda hubung dan **tunggal**: *ten-dollar bill*.

      - *ten-dollars* / *tens-dollar* → ada -s.
      - *ten dollars* → bukan adjective.

      - **Arti:** Dia membayar dengan uang kertas sepuluh dolar.
      - **Kosakata:** *pay* (V2 *paid*) = membayar · *bill* = uang kertas
    source: https://en.wikipedia.org/wiki/English_plurals
  - id: a20
    tier: A
    type: choice
    objective: count-noncount
    prompt: 'Diagnosis kalimat ini: *We need more equipments for the lab.*'
    choices: ['Sudah benar', 'Kurang verb', 'Kurang subject', 'equipment tidak bisa jamak: hapus -s']
    answer: D
    explanation: |
      **Bedah kalimat:** {S: We} {V: need} {O: more {X: equipments}} {K: for the lab}.

      *equipment* (peralatan) tidak bisa dihitung, jadi tidak diberi -s.

      - **Perbaikan:** {S: We} {V: need} {O: more equipment} {K: for the lab}.
      - **Arti:** Kami butuh lebih banyak peralatan untuk laboratorium.
      - **Kosakata:** *equipment* = peralatan · *lab* = laboratorium
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/index.html

  # ---------------------------------------------------------------- Tier B: format BEPT
  - id: b01
    tier: B
    type: choice
    objective: plural
    prompt: Rainbows and auroras are natural ____ caused by light.
    choices: ['phenomenon', 'phenomenas', 'phenomena', 'phenomenons of']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: Rainbows and auroras} {V: are} {O: natural phenomena} {K: caused by light}.

      Subject jamak → pelengkapnya juga jamak. Jamak Yunani: **phenomenon → phenomena**.

      - *phenomenon* → tunggal.
      - *phenomenas* / *phenomenons of* → bentuk salah.

      - **Arti:** Pelangi dan aurora adalah fenomena alam yang disebabkan oleh cahaya.
      - **Kosakata:** *rainbow* = pelangi · *phenomenon* (jamak *phenomena*) = fenomena · *cause* = menyebabkan · *light* = cahaya
    source: https://en.wikipedia.org/wiki/English_plurals
  - id: b02
    tier: B
    type: choice
    objective: count-noncount
    prompt: The research team gathered ____ about local farming practices.
    choices: ['a great deal of information', 'many informations', 'an information', 'a number of information']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The research team} {V: gathered} {O: a great deal of information} {K: about local farming practices}.

      *information* tidak bisa dihitung → **a great deal of / much / a lot of**.

      - *many informations* / *an information* → memperlakukannya sebagai countable.
      - *a number of* → untuk noun jamak yang bisa dihitung.

      - **Arti:** Tim peneliti mengumpulkan banyak sekali informasi tentang praktik pertanian setempat.
      - **Kosakata:** *gather* = mengumpulkan · *a great deal of* = banyak sekali · *farming practice* = praktik pertanian
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: b03
    tier: B
    type: choice
    objective: noun-form
    prompt: The rapid ____ of technology has changed how people work.
    choices: ['develop', 'developed', 'developing', 'development']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The rapid development of technology} {V: has changed} {O: how people work}.

      *the rapid ___ of* → setelah adjective, sebelum *of* → **noun**: *development*.

      - *develop* → verb. *developed* / *developing* → bentuk verb atau adjective.

      - **Arti:** Perkembangan teknologi yang pesat telah mengubah cara orang bekerja.
      - **Kosakata:** *rapid* = pesat · *development* = perkembangan · *technology* = teknologi
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: b04
    tier: B
    type: choice
    objective: quantifier
    prompt: Both ____ agreed to the new contract.
    choices: ['company', 'companies', 'the company', 'company of']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: Both companies} {V: agreed} {K: to the new contract}.

      **both** (keduanya) + noun **jamak**.

      - *company* / *the company* → tunggal.
      - *company of* → bentuk salah.

      - **Arti:** Kedua perusahaan menyetujui kontrak baru itu.
      - **Kosakata:** *both* = kedua · *agree to* = menyetujui · *contract* = kontrak
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: b05
    tier: B
    type: choice
    objective: plural
    prompt: The committee will evaluate each proposal based on three ____.
    choices: ['criterion', 'criterions', 'criterias', 'criteria']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The committee} {V: will evaluate} {O: each proposal} {K: based on three criteria}.

      *three* → jamak. Jamak Yunani: **criterion → criteria**.

      - *criterion* → tunggal.
      - *criterions* / *criterias* → bentuk salah.

      - **Arti:** Panitia akan menilai setiap proposal berdasarkan tiga kriteria.
      - **Kosakata:** *evaluate* = menilai · *based on* = berdasarkan · *criterion* (jamak *criteria*) = kriteria
    source: https://en.wikipedia.org/wiki/English_plurals
  - id: b06
    tier: B
    type: choice
    objective: compound
    prompt: Komodo National Park is home to a ____ lizard species.
    choices: ['three-meter-long', 'three-meters-long', 'three meters long', 'long three meters']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Komodo National Park} {V: is} {O: home} {K: to a three-meter-long lizard species}.

      Ukuran yang menjadi **adjective** di depan noun → tanda hubung dan **tunggal**: *three-meter-long*.

      - *three-meters-long* → noun di posisi adjective tidak diberi -s.
      - *three meters long* → benar hanya di belakang (*The lizard is three meters long*).
      - *long three meters* → urutan salah.

      - **Arti:** Taman Nasional Komodo adalah habitat spesies kadal sepanjang tiga meter.
      - **Kosakata:** *national park* = taman nasional · *be home to* = menjadi habitat · *lizard* = kadal · *species* = spesies
    source: https://en.wikipedia.org/wiki/English_plurals
  - id: b07
    tier: B
    type: choice
    objective: count-noncount
    prompt: ____ volunteers helped clean the beach after the festival.
    choices: ['A great deal of', 'Much', 'A large number of', 'An amount of']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: A large number of volunteers} {V: helped} {O: clean the beach} {K: after the festival}.

      *volunteers* bisa dihitung → **a large number of**.

      - *A great deal of* / *Much* / *An amount of* → untuk noun yang tidak bisa dihitung.

      - **Arti:** Sejumlah besar sukarelawan membantu membersihkan pantai setelah festival.
      - **Kosakata:** *a large number of* = sejumlah besar · *volunteer* = sukarelawan · *beach* = pantai
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: b08
    tier: B
    type: choice
    objective: noun-form
    prompt: ____ is the study of living things and their environment.
    choices: ['Biological', 'Biology', 'Biologist', 'Biologically']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: Biology} {V: is} {O: the study of living things and their environment}.

      Posisi subject → noun. Yang dimaksud **ilmu**, bukan orang → *Biology*.

      - *Biological* → adjective. *Biologically* → adverb.
      - *Biologist* → ahli biologi (orang), tidak cocok dengan *the study of*.

      - **Arti:** Biologi adalah ilmu tentang makhluk hidup dan lingkungannya.
      - **Kosakata:** *study* = ilmu, kajian · *living things* = makhluk hidup · *environment* = lingkungan
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: b09
    tier: B
    type: choice
    objective: quantifier
    prompt: Another ____ will be built next to the station.
    choices: ['hotels', 'of the hotels', 'the hotel', 'hotel']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: Another hotel} {V: will be built} {K: next to the station}.

      **another** (satu lagi) + noun **tunggal**.

      - *hotels* → jamak (pakai *other hotels*).
      - *of the hotels* → *another of the hotels* hanya dipakai dengan makna lain.
      - *the hotel* → *another the* tidak gramatikal.

      - **Arti:** Satu hotel lagi akan dibangun di sebelah stasiun.
      - **Kosakata:** *another* = satu lagi · *next to* = di sebelah · *station* = stasiun
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: b10
    tier: B
    type: choice
    objective: count-noncount
    prompt: Travelers should not carry too ____ luggage on the plane.
    choices: ['much', 'many', 'few', 'a number of']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Travelers} {V: should not carry} {O: too much luggage} {K: on the plane}.

      *luggage* (bagasi) tidak bisa dihitung → **much**.

      - *many* / *few* / *a number of* → untuk noun jamak yang bisa dihitung.

      - **Arti:** Para penumpang sebaiknya tidak membawa terlalu banyak bagasi di pesawat.
      - **Kosakata:** *traveler* = pelancong, penumpang · *carry* = membawa · *luggage* = bagasi · *plane* = pesawat
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/index.html
  - id: b11
    tier: B
    type: choice
    objective: noun-form
    prompt: The ____ of the ancient city was an accident.
    choices: ['discover', 'discovered', 'discovery', 'discoverer']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The discovery of the ancient city} {V: was} {O: an accident}.

      *the ___ of* → noun. Yang kebetulan adalah **penemuannya** (peristiwa), bukan orangnya → *discovery*.

      - *discover* → verb. *discovered* → V2/V3.
      - *discoverer* → orang yang menemukan, dan orang tidak bisa disebut *an accident*.

      - **Arti:** Penemuan kota kuno itu terjadi secara tidak sengaja.
      - **Kosakata:** *discovery* = penemuan · *ancient* = kuno · *accident* = kebetulan, kecelakaan
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: b12
    tier: B
    type: choice
    objective: plural
    prompt: Scientists have identified more than 300 ____ of bats in Indonesia.
    choices: ['specie', 'specieses', 'specy', 'species']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: Scientists} {V: have identified} {O: more than 300 species of bats} {K: in Indonesia}.

      *species* bentuk tunggal dan jamaknya **sama**: *one species, 300 species*.

      - *specie* / *specy* → bentuk yang tidak ada untuk makna ini.
      - *specieses* → salah.

      - **Arti:** Para ilmuwan telah mengidentifikasi lebih dari 300 spesies kelelawar di Indonesia.
      - **Kosakata:** *identify* = mengidentifikasi · *species* = spesies · *bat* = kelelawar
    source: https://en.wikipedia.org/wiki/English_plurals
  - id: b13
    tier: B
    type: choice
    objective: count-noncount
    prompt: There were ____ mistakes in the report, so it was accepted.
    choices: ['little', 'few', 'much', 'a little']
    answer: B
    explanation: |
      **Kalimat lengkap:** {K: There} {V: were} {S: few mistakes} {K: in the report}, {C: so} {S: it} {V: was accepted}.

      *mistakes* bisa dihitung → *few* / *a few*. Konteksnya positif (laporan diterima karena **sedikit** kesalahan) → *few* (hampir tidak ada).

      - *little* / *much* / *a little* → untuk uncountable.

      - **Arti:** Hanya ada sedikit kesalahan dalam laporan itu, jadi laporannya diterima.
      - **Kosakata:** *few* = sedikit (hampir tidak ada) · *mistake* = kesalahan · *accept* = menerima
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: b14
    tier: B
    type: choice
    objective: noun-form
    prompt: Regular exercise improves both physical and mental ____.
    choices: ['health', 'healthy', 'healthily', 'healthful']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Regular exercise} {V: improves} {O: both physical and mental health}.

      *physical and mental* adalah adjective, jadi setelahnya butuh **noun**: *health*.

      - *healthy* / *healthful* → adjective. *healthily* → adverb.

      - **Arti:** Olahraga teratur meningkatkan kesehatan fisik dan mental.
      - **Kosakata:** *regular* = teratur · *exercise* = olahraga · *improve* = meningkatkan · *physical* = fisik · *mental* = mental · *health* = kesehatan
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: b15
    tier: B
    type: choice
    objective: quantifier
    prompt: Each of the ____ received a certificate.
    choices: ['participant', 'participation', 'participants', 'participate']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: Each of the participants} {V: received} {O: a certificate}.

      **each of the + noun jamak** (setiap orang dari para peserta). Verb-nya tetap tunggal (*received*).

      - *participant* → *each of the* harus diikuti jamak.
      - *participation* → noun benda (partisipasi).
      - *participate* → verb.

      - **Arti:** Setiap peserta menerima sertifikat.
      - **Kosakata:** *participant* = peserta · *receive* = menerima · *certificate* = sertifikat
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: b16
    tier: B
    type: choice
    style: error
    objective: count-noncount
    prompt: 'The [[library]] has [[recently]] received a lot of [[new]] [[furnitures]].'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The library} {V: has recently received} {O: a lot of new {X: furnitures}}.

      *furniture* tidak bisa dihitung, jadi tanpa -s. *a lot of* bisa dipakai untuk countable maupun uncountable, jadi bagian itu sudah benar.

      - **Perbaikan:** {S: The library} {V: has recently received} {O: a lot of new furniture}.
      - **Arti:** Perpustakaan itu baru saja menerima banyak perabot baru.
      - **Kosakata:** *library* = perpustakaan · *recently* = baru-baru ini · *furniture* = perabot
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/index.html
  - id: b17
    tier: B
    type: choice
    style: error
    objective: quantifier
    prompt: 'One of the [[most]] famous [[temple]] in Bali [[is]] located [[on]] a rock in the sea.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: One of the most famous {X: temple} in Bali} {V: is located} {K: on a rock in the sea}.

      *one of the* + noun **jamak**: *temples*. Verb-nya tetap tunggal (*is*) karena subject-nya *one*.

      - **Perbaikan:** {S: One of the most famous temples in Bali} {V: is located} {K: on a rock in the sea}.
      - **Arti:** Salah satu pura paling terkenal di Bali terletak di atas batu karang di tengah laut.
      - **Kosakata:** *famous* = terkenal · *temple* = pura, candi · *be located* = terletak · *rock* = batu karang
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: b18
    tier: B
    type: choice
    style: error
    objective: plural
    prompt: 'The [[mans]] [[working]] [[on]] the bridge wore [[safety]] helmets.'
    answer: A
    explanation: |
      **Bedah kalimat:** {S: The {X: mans} working on the bridge} {V: wore} {O: safety helmets}.

      Jamak *man* tidak beraturan: **men**.

      - **Perbaikan:** {S: The men working on the bridge} {V: wore} {O: safety helmets}.
      - **Arti:** Para pria yang bekerja di jembatan itu memakai helm pengaman.
      - **Kosakata:** *man* (jamak *men*) = pria · *bridge* = jembatan · *wear* (V2 *wore*) = memakai · *safety helmet* = helm pengaman
    source: https://en.wikipedia.org/wiki/English_plurals
  - id: b19
    tier: B
    type: choice
    style: error
    objective: noun-form
    prompt: 'The [[success]] of the project depended on the [[cooperate]] [[of]] all [[departments]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The success of the project} {V: depended} {K: on the {X: cooperate} of all departments}.

      *the ___ of* → butuh noun: *cooperation*. *cooperate* adalah verb.

      - **Perbaikan:** … {K: on the cooperation of all departments}.
      - **Arti:** Keberhasilan proyek itu bergantung pada kerja sama semua departemen.
      - **Kosakata:** *success* = keberhasilan · *depend on* = bergantung pada · *cooperation* = kerja sama · *department* = departemen
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: b20
    tier: B
    type: choice
    style: error
    objective: compound
    prompt: 'She signed a [[two-years]] [[contract]] [[with]] a [[publishing]] company.'
    answer: A
    explanation: |
      **Bedah kalimat:** {S: She} {V: signed} {O: a {X: two-years} contract} {K: with a publishing company}.

      Angka + noun di depan noun → **tunggal**: *two-year contract*.

      - **Perbaikan:** {S: She} {V: signed} {O: a two-year contract} {K: with a publishing company}.
      - **Arti:** Dia menandatangani kontrak dua tahun dengan sebuah perusahaan penerbitan.
      - **Kosakata:** *sign* = menandatangani · *contract* = kontrak · *publishing company* = perusahaan penerbitan
    source: https://en.wikipedia.org/wiki/English_plurals
  - id: b21
    tier: B
    type: choice
    style: error
    objective: count-noncount
    prompt: 'The [[professor]] gave us [[a lot of]] useful [[advices]] about [[writing]] essays.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The professor} {V: gave} {O: us} {O: a lot of useful {X: advices}} {K: about writing essays}.

      *advice* tidak bisa dihitung, jadi tanpa -s.

      - **Perbaikan:** … {O: a lot of useful advice} {K: about writing essays}.
      - **Arti:** Profesor itu memberi kami banyak nasihat berguna tentang menulis esai.
      - **Kosakata:** *useful* = berguna · *advice* = nasihat · *essay* = esai
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/index.html
  - id: b22
    tier: B
    type: choice
    style: error
    objective: quantifier
    prompt: '[[Every]] [[employees]] must [[wear]] an ID [[card]] at work.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: Every {X: employees}} {V: must wear} {O: an ID card} {K: at work}.

      *every* + noun **tunggal**: *employee*.

      - **Perbaikan:** {S: Every employee} {V: must wear} {O: an ID card} {K: at work}.
      - **Arti:** Setiap karyawan wajib memakai kartu identitas di tempat kerja.
      - **Kosakata:** *employee* = karyawan · *wear* = memakai · *ID card* = kartu identitas
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: b23
    tier: B
    type: choice
    style: error
    objective: noun-form
    prompt: 'The old [[museum]] [[attracts]] [[thousands]] of [[visits]] every year.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The old museum} {V: attracts} {O: thousands of {X: visits}} {K: every year}.

      Yang **tertarik** datang adalah orang: *visitors* (pengunjung). *visits* adalah kunjungan (peristiwa), dan kunjungan tidak bisa "tertarik".

      - **Perbaikan:** {S: The old museum} {V: attracts} {O: thousands of visitors} {K: every year}.
      - **Arti:** Museum tua itu menarik ribuan pengunjung setiap tahun.
      - **Kosakata:** *attract* = menarik · *thousands of* = ribuan · *visitor* = pengunjung · *visit* = kunjungan
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: b24
    tier: B
    type: choice
    style: error
    objective: count-noncount
    prompt: 'There [[is]] [[a]] [[large]] [[number]] of pollution in the river.'
    answer: D
    explanation: |
      **Bedah kalimat:** {K: There} {V: is} {S: a large {X: number} of pollution} {K: in the river}.

      *pollution* tidak bisa dihitung → **amount**, bukan *number*.

      - **Perbaikan:** {K: There} {V: is} {S: a large amount of pollution} {K: in the river}.
      - **Arti:** Ada banyak sekali polusi di sungai itu.
      - **Kosakata:** *a large amount of* = sejumlah besar (tidak bisa dihitung) · *pollution* = polusi · *river* = sungai
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: b25
    tier: B
    type: choice
    style: error
    objective: plural
    prompt: 'The [[data]] from the survey [[were]] analyzed by two [[researcher]] [[from]] the university.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The data from the survey} {V: were analyzed} {K: by two {X: researcher} from the university}.

      *two* → jamak: *researchers*. *data were* sudah benar (*data* jamak dari *datum*, dalam gaya akademik).

      - **Perbaikan:** … {K: by two researchers from the university}.
      - **Arti:** Data dari survei itu dianalisis oleh dua peneliti dari universitas.
      - **Kosakata:** *data* = data · *survey* = survei · *analyze* = menganalisis · *researcher* = peneliti
    source: https://en.wikipedia.org/wiki/English_plurals

  # ---------------------------------------------------------------- Tier C: kalimat panjang & jebakan
  - id: c01
    tier: C
    type: choice
    objective: noun-form
    prompt: The ____ of rice terraces in Bali reflects a thousand-year-old system of water management called subak.
    choices: ['beautify', 'beauty', 'beautiful', 'beautifully']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The beauty of rice terraces in Bali} {V: reflects} {O: a thousand-year-old system of water management} {K: called subak}.

      *The ___ of* → noun: *beauty*. Perhatikan juga *thousand-year-old*: angka + noun sebagai adjective tetap tunggal.

      - *beautify* → verb. *beautiful* → adjective. *beautifully* → adverb.

      - **Arti:** Keindahan sawah terasering di Bali mencerminkan sistem pengelolaan air berusia seribu tahun yang disebut subak.
      - **Kosakata:** *beauty* = keindahan · *rice terrace* = sawah terasering · *reflect* = mencerminkan · *water management* = pengelolaan air
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: c02
    tier: C
    type: choice
    style: error
    objective: count-noncount
    prompt: 'Recent [[research]] on sleep [[has produced]] [[some]] surprising [[evidences]].'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: Recent research on sleep} {V: has produced} {O: some surprising {X: evidences}}.

      *evidence* (bukti) tidak bisa dihitung, jadi tanpa -s. Untuk menghitungnya: *pieces of evidence*. *research* juga uncountable, jadi *has produced* (tunggal) sudah benar.

      - **Perbaikan:** {S: Recent research on sleep} {V: has produced} {O: some surprising evidence}.
      - **Arti:** Penelitian terbaru tentang tidur telah menghasilkan beberapa bukti yang mengejutkan.
      - **Kosakata:** *research* = penelitian · *produce* = menghasilkan · *surprising* = mengejutkan · *evidence* = bukti
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/index.html
  - id: c03
    tier: C
    type: choice
    objective: quantifier
    prompt: Although the island has ____, only one of them is open to tourists.
    choices: ['several beaches', 'several beach', 'a several beaches', 'much beaches']
    answer: A
    explanation: |
      **Kalimat lengkap:** {C: Although} {S: the island} {V: has} {O: several beaches}, {S: only one of them} {V: is} {O: open} {K: to tourists}.

      **several** + jamak: *several beaches*. *one of them* memperkuat bahwa pantainya lebih dari satu.

      - *several beach* → tunggal.
      - *a several* → *several* tidak memakai *a*.
      - *much beaches* → *much* untuk uncountable.

      - **Arti:** Meskipun pulau itu memiliki beberapa pantai, hanya satu yang terbuka untuk wisatawan.
      - **Kosakata:** *island* = pulau · *several* = beberapa · *beach* = pantai · *be open to* = terbuka untuk
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: c04
    tier: C
    type: choice
    style: error
    objective: noun-form
    prompt: 'The [[museum]] [[displays]] tools that show the [[invent]] of early farming [[communities]].'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The museum} {V: displays} {O: tools} [{C: that} {V: show} {O: the {X: invent} of early farming communities}].

      *the ___ of* → noun. Yang ditunjukkan adalah **daya cipta / penemuan**: *inventiveness* atau *inventions*. *invent* adalah verb.

      - **Perbaikan:** … {V: show} {O: the inventions of early farming communities}.
      - **Arti:** Museum itu memamerkan alat-alat yang menunjukkan penemuan masyarakat petani awal.
      - **Kosakata:** *display* = memamerkan · *tool* = alat · *invention* = penemuan · *farming community* = masyarakat petani
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: c05
    tier: C
    type: choice
    objective: plural
    prompt: The fossil record shows that many ____ of dinosaurs had feathers.
    choices: ['specie', 'kind', 'type', 'species']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The fossil record} {V: shows} [{C: that} {S: many species of dinosaurs} {V: had} {O: feathers}].

      *many* + jamak. *species* bentuk jamaknya sama dengan tunggal.

      - *specie* → tidak ada untuk makna ini.
      - *kind* / *type* → tunggal, padahal didahului *many* (harusnya *kinds / types*).

      - **Arti:** Catatan fosil menunjukkan bahwa banyak spesies dinosaurus memiliki bulu.
      - **Kosakata:** *fossil record* = catatan fosil · *species* = spesies · *feather* = bulu
    source: https://en.wikipedia.org/wiki/English_plurals
  - id: c06
    tier: C
    type: choice
    style: error
    objective: compound
    prompt: 'The [[six-weeks]] [[training]] program prepares [[volunteers]] to work in [[remote]] villages.'
    answer: A
    explanation: |
      **Bedah kalimat:** {S: The {X: six-weeks} training program} {V: prepares} {O: volunteers} {K: to work in remote villages}.

      Angka + noun di depan noun → **tunggal**: *six-week*.

      - **Perbaikan:** {S: The six-week training program} {V: prepares} …
      - **Arti:** Program pelatihan enam minggu itu menyiapkan sukarelawan untuk bekerja di desa-desa terpencil.
      - **Kosakata:** *training program* = program pelatihan · *prepare* = menyiapkan · *volunteer* = sukarelawan · *remote* = terpencil
    source: https://en.wikipedia.org/wiki/English_plurals
  - id: c07
    tier: C
    type: choice
    objective: count-noncount
    prompt: The flood destroyed crops and left ____ in the region without enough food.
    choices: ['a great deal of family', 'much families', 'a large number of families', 'an amount of families']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The flood} {V: destroyed} {O: crops} and {V: left} {O: a large number of families} {K: in the region without enough food}.

      *families* bisa dihitung → **a large number of**.

      - *a great deal of* / *much* / *an amount of* → untuk uncountable.

      - **Arti:** Banjir itu menghancurkan tanaman dan membuat banyak keluarga di wilayah itu kekurangan makanan.
      - **Kosakata:** *destroy* = menghancurkan · *crop* = tanaman pangan · *leave* (V2 *left*) = membuat / meninggalkan · *region* = wilayah
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: c08
    tier: C
    type: choice
    style: error
    objective: noun-form
    prompt: 'In the 1960s, Indonesia [[launched]] a program to increase [[productive]] [[in]] the [[agricultural]] sector.'
    answer: B
    explanation: |
      **Bedah kalimat:** {K: In the 1960s}, {S: Indonesia} {V: launched} {O: a program} {K: to increase {X: productive} in the agricultural sector}.

      Setelah verb *increase* butuh **object noun**: *productivity* (produktivitas). *productive* adalah adjective. *agricultural* sudah benar sebagai adjective untuk *sector*.

      - **Perbaikan:** … {K: to increase productivity in the agricultural sector}.
      - **Arti:** Pada tahun 1960-an, Indonesia meluncurkan program untuk meningkatkan produktivitas di sektor pertanian.
      - **Kosakata:** *launch* = meluncurkan · *increase* = meningkatkan · *productivity* = produktivitas · *agricultural sector* = sektor pertanian
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: c09
    tier: C
    type: choice
    objective: quantifier
    prompt: Neither of the two ____ was able to explain the strange results.
    choices: ['scientists', 'scientist', 'science', 'scientific']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Neither of the two scientists} {V: was} {O: able} {K: to explain the strange results}.

      **neither of the + jamak** (tidak satu pun dari keduanya). Verb-nya tunggal (*was*).

      - *scientist* → *of the two* harus diikuti jamak.
      - *science* → ilmu, bukan orang.
      - *scientific* → adjective.

      - **Arti:** Tidak satu pun dari kedua ilmuwan itu bisa menjelaskan hasil yang aneh tersebut.
      - **Kosakata:** *neither of* = tidak satu pun dari · *scientist* = ilmuwan · *explain* = menjelaskan · *strange* = aneh
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/plurals_articles_and_quantity_words.html
  - id: c10
    tier: C
    type: choice
    style: error
    objective: plural
    prompt: 'Most bacteria [[are]] harmless, and [[some]] even [[help]] protect the body against harmful [[bacterias]].'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: Most bacteria} {V: are} {O: harmless}, {C: and} {S: some} {K: even} {V: help} {O: protect the body} {K: against harmful {X: bacterias}}.

      *bacteria* **sudah jamak** (tunggalnya *bacterium*), jadi tidak diberi -s lagi. Kalimat pertama (*Most bacteria are*) sudah menunjukkan bentuk yang benar.

      - **Perbaikan:** … {K: against harmful bacteria}.
      - **Arti:** Sebagian besar bakteri tidak berbahaya, dan sebagian bahkan membantu melindungi tubuh dari bakteri berbahaya.
      - **Kosakata:** *bacterium* (jamak *bacteria*) = bakteri · *harmless* = tidak berbahaya · *protect* = melindungi · *harmful* = berbahaya
    source: https://en.wikipedia.org/wiki/English_plurals
  - id: c11
    tier: C
    type: choice
    objective: noun-form
    prompt: Rapid ____ has caused many rural residents to move to big cities.
    choices: ['industrial', 'industrialization', 'industrialize', 'industrially']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: Rapid industrialization} {V: has caused} {O: many rural residents} {K: to move to big cities}.

      *Rapid* (adjective) + ___ sebagai subject → **noun**: *industrialization*.

      - *industrial* → adjective.
      - *industrialize* → verb. *industrially* → adverb.

      - **Arti:** Industrialisasi yang pesat telah menyebabkan banyak warga desa pindah ke kota-kota besar.
      - **Kosakata:** *rapid* = pesat · *industrialization* = industrialisasi · *cause* = menyebabkan · *rural resident* = warga desa
    source: https://owl.purdue.edu/owl/general_writing/mechanics/parts_of_speech_overview.html
  - id: c12
    tier: C
    type: choice
    style: error
    objective: count-noncount
    prompt: 'Students [[who]] [[do]] their [[homeworks]] regularly usually [[perform]] better on exams.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: Students} [{C: who} {V: do} {O: their {X: homeworks}} {K: regularly}] {K: usually} {V: perform} {K: better on exams}.

      *homework* tidak bisa dihitung, jadi tanpa -s.

      - **Perbaikan:** {S: Students} [{C: who} {V: do} {O: their homework} {K: regularly}] …
      - **Arti:** Siswa yang mengerjakan PR secara teratur biasanya lebih baik dalam ujian.
      - **Kosakata:** *homework* = PR · *regularly* = secara teratur · *perform* = berprestasi · *exam* = ujian
    source: https://owl.purdue.edu/owl/general_writing/grammar/count_and_noncount_nouns/index.html

---

# Noun: Countable, Plural & Bentuk Kata

Di Written Expression, soal noun biasanya menguji tiga hal:

1. **Bisa dihitung atau tidak?** Ini menentukan *many/much*, *few/little*, dan boleh tidaknya ditambah -s.
2. **Tunggal atau jamak?** Bergantung pada kata di depannya (*every*, *several*, *one of the*).
3. **Bentuk katanya noun atau bukan?** *decision* vs *decide*, *health* vs *healthy*.

| Label | Di modul ini dipakai untuk |
|---|---|
| {S: S} | Subject |
| {V: V} | Verb |
| {O: O} | Object / pelengkap |
| {K: K} | Keterangan |
| {C: C} | Connector |
| {X: X} | Bagian yang salah |

## Di BEPT muncul seperti ini

**Structure:**

> The research team gathered ____ about local farming practices.
>
> (A) a great deal of information · (B) many informations · (C) an information · (D) a number of information

{S: The research team} {V: gathered} {O: a great deal of information} {K: about local farming practices}.

*information* tidak bisa dihitung, jadi jawabannya **(A)**.

*Arti: Tim peneliti mengumpulkan banyak sekali informasi tentang praktik pertanian setempat.*

**Written Expression:**

> One of the *most* (A) famous *temple* (B) in Bali *is* (C) located *on* (D) a rock in the sea.

{S: One of the most famous {X: temple} in Bali} {V: is located} …

*one of the* + jamak: *temples*. Jawabannya **(B)**.

*Arti: Salah satu pura paling terkenal di Bali terletak di atas batu karang di tengah laut.*

## Countable vs uncountable

| | Countable (bisa dihitung) | Uncountable (tidak bisa dihitung) |
|---|---|---|
| Contoh | student, book, idea, mistake, family | water, information, advice, equipment |
| Boleh *a/an* & -s? | ✅ a book, books | ❌ ~~an advice~~, ~~advices~~ |
| Banyak | **many**, a number of | **much**, a great deal of, an amount of |
| Sedikit | **few / a few** | **little / a little** |
| Lebih sedikit | **fewer** | **less** |
| Keduanya | a lot of, lots of, some, any, plenty of | ← sama |

**Uncountable yang sering dijebak** (selalu tanpa -s):

*information, advice, equipment, furniture, luggage, baggage, research, evidence, knowledge,
homework, news, traffic, pollution, money, progress, machinery*

> [!WARNING]
> ❌ *informations, advices, equipments, furnitures, homeworks, evidences*
> Untuk menghitungnya pakai *a piece of*: *a piece of advice*, *two pieces of furniture*.

## Jamak tak beraturan

| Tunggal | Jamak | Arti |
|---|---|---|
| child | **children** | anak |
| man / woman | **men / women** | pria / wanita |
| tooth / foot | **teeth / feet** | gigi / kaki |
| phenomenon | **phenomena** | fenomena |
| criterion | **criteria** | kriteria |
| datum | **data** | data |
| bacterium | **bacteria** | bakteri |
| species | **species** | spesies (sama) |

## Kata di depan menentukan tunggal/jamak

| + noun **tunggal** | + noun **jamak** |
|---|---|
| each, every, another, a/an, one | several, many, both, a few, a number of |
| | **one of the** + jamak · **each of the** + jamak · **neither of the** + jamak |

*one of the temples **is*** · *each of the participants **received*** → noun-nya jamak, verb-nya
ikut *one / each* (tunggal).

## Angka + noun sebagai adjective

Kalau angka + noun berada **di depan noun lain**, pakai tanda hubung dan **tanpa -s**:

| ✅ Benar | ❌ Salah | Tapi di belakang |
|---|---|---|
| a **five-year** plan | a five-years plan | The plan lasts five **years**. |
| a **ten-dollar** bill | a ten-dollars bill | It costs ten **dollars**. |
| a **three-meter-long** lizard | a three-meters-long lizard | It is three **meters** long. |

## Bentuk noun

Posisi yang **wajib noun**: setelah *the / a / his / their*, setelah adjective, sebelum *of*,
sebagai subject, dan sebagai object verb.

| Verb / Adj | Noun benda | Noun orang |
|---|---|---|
| decide | **decision** | — |
| develop | **development** | developer |
| discover | **discovery** | discoverer |
| cooperate | **cooperation** | — |
| healthy | **health** | — |
| productive | **productivity** | producer |
| economic | **economy** | **economist** |
| biological | **biology** | **biologist** |
| visit | **visit** (kunjungan) | **visitor** |

> [!TIP]
> Cek maknanya: **orang** atau **benda/peristiwa**? *The museum attracts thousands of **visitors***
> (orang), bukan *visits*. *My uncle is an **economist*** (orang), bukan *economy*.

## Alur mengerjakan soal

```mermaid
flowchart TD
  A["Noun digarisbawahi / celah di posisi noun"] --> B{"Posisinya butuh noun?"}
  B -->|ya, tapi kata itu verb/adj| C["Ganti bentuk: decision, health, productivity"]
  B -->|ya| D{"Uncountable?"}
  D -->|ya| E["Tanpa -s, tanpa a/an, pakai much / little / amount"]
  D -->|tidak| F{"Kata di depannya?"}
  F -->|each / every / another| G["Tunggal"]
  F -->|several / both / one of the / many| H["Jamak, cek jamak tak beraturan"]
```

## Ringkasan satu layar

| Cek | Aturan |
|---|---|
| many / much | many + countable · much + uncountable |
| few / little | few + countable · little + uncountable |
| number / amount | a number of + countable · an amount of + uncountable |
| Selalu tanpa -s | information, advice, equipment, furniture, luggage, research, evidence, homework, news |
| Jamak khusus | children, men, women, teeth, phenomena, criteria, data, bacteria, species |
| Tunggal setelah | each, every, another, a/an |
| Jamak setelah | several, both, many, one of the, each of the |
| Angka + noun di depan noun | a five-year plan (tanpa -s) |
| Bentuk | the ___ of → noun · orang vs benda (economist / economy) |

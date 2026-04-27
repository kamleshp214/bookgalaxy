-- Book Galaxy Database
-- Import this file into your MySQL/MariaDB database

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------
CREATE TABLE `users` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(180) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: books
-- --------------------------------------------------------
CREATE TABLE `books` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `author` VARCHAR(160) NOT NULL,
  `category` ENUM('Fiction','Non-Fiction','Poetry','Educational / Course Related','Hindi Literature') NOT NULL,
  `language` ENUM('English','Hindi','Bilingual') NOT NULL DEFAULT 'English',
  `description` TEXT NOT NULL,
  `cover_image_path` VARCHAR(255) NOT NULL DEFAULT 'assets/images/default_cover.jpg',
  `pdf_file_path` VARCHAR(255) NOT NULL DEFAULT 'books/sample.pdf',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_category` (`category`),
  KEY `idx_language` (`language`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: favorites
-- --------------------------------------------------------
CREATE TABLE `favorites` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) UNSIGNED NOT NULL,
  `book_id` INT(11) UNSIGNED NOT NULL,
  `added_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_fav` (`user_id`,`book_id`),
  KEY `fk_fav_user` (`user_id`),
  KEY `fk_fav_book` (`book_id`),
  CONSTRAINT `fk_fav_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_fav_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Sample Books Data
-- --------------------------------------------------------
INSERT INTO `books` (`title`, `author`, `category`, `language`, `description`, `cover_image_path`, `pdf_file_path`) VALUES

-- FICTION (6 books)
('The Shadow of the Wind', 'Carlos Ruiz Zafón', 'Fiction', 'English',
 'A young boy discovers a mysterious book in the Cemetery of Forgotten Books in post-war Barcelona. As he unravels the story of its author, he is drawn into a dark web of secrets, love, and obsession.',
 'assets/covers/shadow_wind.jpg', 'books/sample.pdf'),

('1984', 'George Orwell', 'Fiction', 'English',
 'In a totalitarian future society, Winston Smith works for the Ministry of Truth, rewriting history to match the Party\'s ever-changing narrative. A chilling masterpiece about surveillance, power, and the resilience of the human spirit.',
 'assets/covers/1984.jpg', 'books/sample.pdf'),

('The Alchemist', 'Paulo Coelho', 'Fiction', 'English',
 'A young Andalusian shepherd named Santiago embarks on a journey to find a worldly treasure, only to discover that the real treasure lies within himself. A timeless parable about following your dreams.',
 'assets/covers/alchemist.jpg', 'books/sample.pdf'),

('To Kill a Mockingbird', 'Harper Lee', 'Fiction', 'English',
 'Set in the American Deep South during the 1930s, this Pulitzer Prize-winning novel follows young Scout Finch as her father, lawyer Atticus Finch, defends a Black man unjustly accused of a crime.',
 'assets/covers/mockingbird.jpg', 'books/sample.pdf'),

('Brave New World', 'Aldous Huxley', 'Fiction', 'English',
 'A dystopian novel set in a futuristic World State, where citizens are conditioned through biological and psychological means. A provocative exploration of technology, consumerism, and the loss of individuality.',
 'assets/covers/brave_new_world.jpg', 'books/sample.pdf'),

('The Kite Runner', 'Khaled Hosseini', 'Fiction', 'English',
 'A powerful story of friendship, betrayal, and redemption set against the backdrop of Afghanistan\'s turbulent history — from the fall of the monarchy through the Soviet invasion and the rise of the Taliban.',
 'assets/covers/kite_runner.jpg', 'books/sample.pdf'),

-- NON-FICTION (6 books)
('Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', 'Non-Fiction', 'English',
 'A sweeping narrative of human history from the Stone Age to the twenty-first century. Harari challenges our assumptions about the past and the forces that shaped the world we live in today.',
 'assets/covers/sapiens.jpg', 'books/sample.pdf'),

('Atomic Habits', 'James Clear', 'Non-Fiction', 'English',
 'An easy and proven way to build good habits and break bad ones. Clear draws on biology, psychology, and neuroscience to show how tiny changes in behaviour can lead to remarkable results over time.',
 'assets/covers/atomic_habits.jpg', 'books/sample.pdf'),

('The Power of Now', 'Eckhart Tolle', 'Non-Fiction', 'English',
 'A guide to spiritual enlightenment that encourages readers to live in the present moment and disengage from compulsive thinking. A practical and deeply transformative read for anyone seeking inner peace.',
 'assets/covers/power_of_now.jpg', 'books/sample.pdf'),

('Thinking, Fast and Slow', 'Daniel Kahneman', 'Non-Fiction', 'English',
 'Nobel laureate Daniel Kahneman takes readers on a groundbreaking tour of the mind, explaining the two systems that drive the way we think — intuitive fast thinking and deliberate slow thinking.',
 'assets/covers/thinking_fast_slow.jpg', 'books/sample.pdf'),

('The Subtle Art of Not Giving a F*ck', 'Mark Manson', 'Non-Fiction', 'English',
 'A counterintuitive approach to living a good life. Manson argues that improving our lives involves not thinking positively but confronting painful truths and embracing our limitations honestly.',
 'assets/covers/subtle_art.jpg', 'books/sample.pdf'),

('Ikigai: The Japanese Secret', 'Héctor García & Francesc Miralles', 'Non-Fiction', 'English',
 'The Japanese concept of Ikigai — your reason for being — is explored in this uplifting guide to finding your purpose in life. Draws on interviews with centenarians from Okinawa.',
 'assets/covers/ikigai.jpg', 'books/sample.pdf'),

-- POETRY (6 books)
('The Complete Poems of Emily Dickinson', 'Emily Dickinson', 'Poetry', 'English',
 'A comprehensive collection of Emily Dickinson\'s nearly 1,800 poems — intimate, enigmatic, and deeply original. Spanning themes of death, nature, love, and immortality with stunning linguistic precision.',
 'assets/covers/emily_dickinson.jpg', 'books/sample.pdf'),

('Leaves of Grass', 'Walt Whitman', 'Poetry', 'English',
 'Whitman\'s landmark collection, first published in 1855, celebrates democracy, nature, love, and friendship. "Song of Myself" remains one of the most ambitious poems in the American literary canon.',
 'assets/covers/leaves_of_grass.jpg', 'books/sample.pdf'),

('Rumi: The Book of Love', 'Jalal al-Din Rumi', 'Poetry', 'English',
 'A curated anthology of Rumi\'s most beloved spiritual poetry, translated by Coleman Barks. These verses on love, longing, and the divine continue to resonate across cultures and centuries.',
 'assets/covers/rumi.jpg', 'books/sample.pdf'),

('The Waste Land and Other Poems', 'T.S. Eliot', 'Poetry', 'English',
 'A landmark of modernist literature, The Waste Land depicts the disillusionment following World War I. Complex, allusive, and multi-layered — essential reading for any student of twentieth-century poetry.',
 'assets/covers/waste_land.jpg', 'books/sample.pdf'),

('Gitanjali (Song Offerings)', 'Rabindranath Tagore', 'Poetry', 'Bilingual',
 'The Nobel Prize-winning collection of devotional poems by Tagore, presented in both English and original Bengali. Spiritual, lyrical, and deeply moving — one of the greatest works in world literature.',
 'assets/covers/gitanjali.jpg', 'books/sample.pdf'),

('Midnight\'s Echoes', 'Arun Kolatkar', 'Poetry', 'English',
 'A compelling collection of modern Indian poetry in English. Kolatkar blends street imagery, mythology, and spiritual themes into a uniquely Indian poetic voice that has influenced generations of writers.',
 'assets/covers/midnights_echoes.jpg', 'books/sample.pdf'),

-- EDUCATIONAL / COURSE RELATED (6 books)
('Introduction to Algorithms', 'Cormen, Leiserson, Rivest & Stein', 'Educational / Course Related', 'English',
 'The definitive textbook on algorithms — known universally as CLRS. Covers sorting, data structures, graph algorithms, and advanced topics with mathematical rigor. Essential for every computer science student.',
 'assets/covers/intro_algorithms.jpg', 'books/sample.pdf'),

('The Pragmatic Programmer', 'David Thomas & Andrew Hunt', 'Educational / Course Related', 'English',
 'A seminal guide for software developers that covers practical programming wisdom — from career guidance to specific techniques for avoiding common traps and creating effective, flexible software.',
 'assets/covers/pragmatic_programmer.jpg', 'books/sample.pdf'),

('Clean Code', 'Robert C. Martin', 'Educational / Course Related', 'English',
 'A handbook of agile software craftsmanship. Robert Martin offers practical advice on writing readable, maintainable, and elegant code — covering naming, functions, comments, formatting, and design.',
 'assets/covers/clean_code.jpg', 'books/sample.pdf'),

('Calculus: Early Transcendentals', 'James Stewart', 'Educational / Course Related', 'English',
 'One of the most widely used calculus textbooks in the world. Stewart presents the fundamentals clearly and rigorously, with hundreds of worked examples and exercises for undergraduate students.',
 'assets/covers/calculus_stewart.jpg', 'books/sample.pdf'),

('Psychology: The Science of Mind and Behaviour', 'Richard Gross', 'Educational / Course Related', 'English',
 'A comprehensive and authoritative introduction to psychology as an academic discipline. Covers biological bases of behaviour, perception, cognition, development, social influence, and abnormal psychology.',
 'assets/covers/psychology_gross.jpg', 'books/sample.pdf'),

('Economics', 'Paul Samuelson & William Nordhaus', 'Educational / Course Related', 'English',
 'The classic introductory economics textbook, now in its nineteenth edition. Covers microeconomics, macroeconomics, and international economics with clear explanations and real-world applications.',
 'assets/covers/economics_samuelson.jpg', 'books/sample.pdf'),

-- HINDI LITERATURE (6 books)
('Godan', 'Munshi Premchand', 'Hindi Literature', 'Hindi',
 'मुंशी प्रेमचंद का सबसे प्रसिद्ध उपन्यास। यह उत्तर भारत के एक किसान होरी की कहानी है जो अपनी पूरी जिंदगी एक गाय पाने का सपना देखता है। ग्रामीण जीवन और सामाजिक यथार्थ का अद्वितीय चित्रण।',
 'assets/covers/godan.jpg', 'books/sample.pdf'),

('Nirmala', 'Munshi Premchand', 'Hindi Literature', 'Hindi',
 'प्रेमचंद का एक मार्मिक उपन्यास जो बाल विवाह और दहेज प्रथा जैसी सामाजिक कुरीतियों पर करारा प्रहार करता है। निर्मला की कहानी आज भी उतनी ही प्रासंगिक है।',
 'assets/covers/nirmala.jpg', 'books/sample.pdf'),

('Raag Darbari', 'Shrilal Shukla', 'Hindi Literature', 'Hindi',
 'हिंदी साहित्य की एक अमर व्यंग्य रचना। स्वतंत्र भारत के ग्रामीण जीवन, राजनीति, शिक्षा और नौकरशाही पर गहरी व्यंग्यात्मक टिप्पणी। साहित्य अकादमी पुरस्कार से सम्मानित।',
 'assets/covers/raag_darbari.jpg', 'books/sample.pdf'),

('Madhushala', 'Harivansh Rai Bachchan', 'Hindi Literature', 'Hindi',
 'हरिवंश राय बच्चन की कालजयी काव्य रचना। जीवन, प्रेम, और मृत्यु के दर्शन को सरल और सुंदर भाषा में प्रस्तुत करती यह पुस्तक हर हिंदी साहित्य प्रेमी के संग्रह में होनी चाहिए।',
 'assets/covers/madhushala.jpg', 'books/sample.pdf'),

('Kamayani', 'Jaishankar Prasad', 'Hindi Literature', 'Hindi',
 'जयशंकर प्रसाद रचित हिंदी का श्रेष्ठ महाकाव्य। मनु और श्रद्धा के माध्यम से मानव जीवन के मनोवैज्ञानिक और आध्यात्मिक पक्षों का गहन चित्रण। छायावाद की अद्वितीय कृति।',
 'assets/covers/kamayani.jpg', 'books/sample.pdf'),

('Pinjar', 'Amrita Pritam', 'Hindi Literature', 'Hindi',
 'अमृता प्रीतम का विभाजन की त्रासदी पर आधारित मार्मिक उपन्यास। पूरो की दर्दनाक कहानी के माध्यम से देश के बंटवारे की पीड़ा और एक स्त्री के संघर्ष को जीवंत रूप दिया गया है।',
 'assets/covers/pinjar.jpg', 'books/sample.pdf');

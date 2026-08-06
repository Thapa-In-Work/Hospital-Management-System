-- ============================================================
-- Hospital Management System - Sample Data
-- 10 doctors and 35 patients
-- Import after hospital_db.sql (or run: mysql -u root < database/seed_data.sql)
-- ============================================================

USE hospital_db;

INSERT INTO doctors (name, department, shift) VALUES
('Dr. John Smith',       'Cardiology',   'Morning'),
('Dr. Sarah Johnson',    'Neurology',    'Afternoon'),
('Dr. Michael Brown',    'Pediatrics',   'Morning'),
('Dr. Emily Davis',      'Oncology',     'Night'),
('Dr. Robert Wilson',    'Orthopedics',  'Afternoon'),
('Dr. Maria Garcia',     'General',      'Morning'),
('Dr. David Lee',        'Cardiology',   'Night'),
('Dr. Jennifer Taylor',  'Pediatrics',   'Afternoon'),
('Dr. James Anderson',   'Neurology',    'Morning'),
('Dr. Linda Martinez',   'Oncology',     'Afternoon');

INSERT INTO patients (name, age, cause, contact_num, dob) VALUES
('Jane Doe',         35, 'Severe Fever',        '9812345670', '1991-05-14'),
('John Carter',      42, 'Broken Arm',          '9823456781', '1984-11-02'),
('Priya Sharma',     28, 'Migraine',            '9834567892', '1998-03-21'),
('Ahmed Khan',       55, 'High Blood Pressure', '9845678903', '1971-07-09'),
('Emily Watson',     31, 'Food Poisoning',      '9856789014', '1995-01-27'),
('Carlos Rivera',    47, 'Diabetes Checkup',    '9867890125', '1979-09-15'),
('Aisha Begum',      24, 'Allergic Reaction',   '9878901236', '2002-12-05'),
('Tom Baker',        60, 'Chest Pain',          '9889012347', '1966-04-18'),
('Lily Chen',        33, 'Back Pain',           '9890123458', '1993-08-30'),
('Omar Faruk',       38, 'Stomach Ulcer',       '9810234569', '1988-02-11'),
('Nina Patel',       26, 'Viral Infection',     '9821345671', '2000-06-23'),
('George Miller',    51, 'Kidney Stones',       '9832456782', '1975-10-07'),
('Sofia Rossi',      29, 'Sinusitis',           '9843567893', '1997-04-16'),
('David Nguyen',     44, 'Fractured Rib',       '9854678904', '1982-12-01'),
('Mary Johnson',     63, 'Arthritis',           '9865789015', '1963-03-08'),
('Ravi Kumar',       36, 'Dengue Fever',        '9876890126', '1990-07-19'),
('Hana Suzuki',      22, 'Bronchitis',          '9887901237', '2004-01-14'),
('Peter Wilson',     49, 'Gastritis',           '9898012348', '1977-05-26'),
('Fatima Noor',      30, 'Skin Rash',           '9809123459', '1996-09-03'),
('Jack Thompson',    57, 'Asthma Attack',       '9810234561', '1969-11-22'),
('Leila Hosseini',   27, 'Ear Infection',       '9821345672', '1999-02-17'),
('Henry Clark',      45, 'Hernia',              '9832456783', '1981-08-05'),
('Amara Obi',        32, 'Malaria',             '9843567894', '1994-04-28'),
('Sam Anderson',     41, 'Torn Ligament',       '9854678905', '1985-06-12'),
('Rosa Diaz',        34, 'Thyroid Checkup',     '9865789016', '1992-10-25'),
('Ali Hassan',       58, 'Cataract',            '9876890127', '1968-01-03'),
('Kim Min-jun',      25, 'Flu Symptoms',        '9887901238', '2001-07-31'),
('Eric Brown',       39, 'Appendicitis',        '9898012349', '1987-03-14'),
('Sara Ahmed',       23, 'Sinus Infection',     '9809123451', '2003-09-09'),
('Mark Davis',       52, 'Pneumonia',           '9810234562', '1974-05-20'),
('Isabella Costa',   37, 'Anemia',              '9821345673', '1989-12-08'),
('Nick Williams',    43, 'Kidney Infection',    '9832456784', '1983-04-02'),
('Meera Joshi',      21, 'Seasonal Allergy',    '9843567895', '2005-06-30'),
('Leo Martin',       48, 'Gallstones',          '9854678906', '1978-09-18'),
('Grace Kim',        40, 'Chronic Cough',       '9865789017', '1986-01-11');

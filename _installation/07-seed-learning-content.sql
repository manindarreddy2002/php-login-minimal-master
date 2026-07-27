-- Seed Learning Content for all empty modules
-- Run in phpMyAdmin SQL tab

-- ── Testing Course ────────────────────────────────────────────────────────────
INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'Introduction to Software Testing', 'Overview of software testing concepts and types', 'Video URL', 'https://www.youtube.com/watch?v=TDynSmrzpXw', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='Testing' AND m.module_title='Testing Fundamentals';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'Test Case Writing', 'How to write effective test cases', 'External Link', '', '', 'https://www.guru99.com/test-case.html', 2
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='Testing' AND m.module_title='Testing Fundamentals';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'Manual Testing Basics', 'Learn manual testing step by step', 'Video URL', 'https://www.youtube.com/watch?v=Nd4HnBMnMHs', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='Testing' AND m.module_title='Manual Testing';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'Selenium Automation', 'Introduction to Selenium WebDriver', 'Video URL', 'https://www.youtube.com/watch?v=_JNs7pDGTs8', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='Testing' AND m.module_title='Automation Testing';

-- ── Python Course ─────────────────────────────────────────────────────────────
INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'Python Basics Tutorial', 'Variables, data types and operators in Python', 'Video URL', 'https://www.youtube.com/watch?v=kqtD5dpn9C8', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='python' AND m.module_title='Python Basics';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'Python Official Docs', 'Official Python documentation reference', 'External Link', '', '', 'https://docs.python.org/3/tutorial/', 2
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='python' AND m.module_title='Python Basics';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'Control Flow in Python', 'If/else, loops and functions explained', 'Video URL', 'https://www.youtube.com/watch?v=PqFKRqpHrjw', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='python' AND m.module_title='Control Flow';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'OOP in Python', 'Classes, objects and inheritance in Python', 'Video URL', 'https://www.youtube.com/watch?v=JeznW_7DlB0', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='python' AND m.module_title='OOP in Python';

-- ── Dot Net Course ────────────────────────────────────────────────────────────
INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'Introduction to .NET Framework', 'Overview of .NET ecosystem and CLR', 'Video URL', 'https://www.youtube.com/watch?v=eIHKZfgddLM', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='Dot Net' AND m.module_title='Introduction to .NET';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'C# Fundamentals', 'Syntax, variables and control structures in C#', 'Video URL', 'https://www.youtube.com/watch?v=GhQdlIFylQ8', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='Dot Net' AND m.module_title='C# Fundamentals';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'ASP.NET MVC Basics', 'Building web apps with ASP.NET MVC', 'Video URL', 'https://www.youtube.com/watch?v=phyV-OQNeRM', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='Dot Net' AND m.module_title='ASP.NET Basics';

-- ── Machine Learning Course ───────────────────────────────────────────────────
INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'ML Fundamentals', 'What is machine learning and its types', 'Video URL', 'https://www.youtube.com/watch?v=ukzFI9rgwfU', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='Machine Learning' AND m.module_title='ML Fundamentals';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'Supervised Learning', 'Regression and classification algorithms', 'Video URL', 'https://www.youtube.com/watch?v=4qVRBYAdLAo', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='Machine Learning' AND m.module_title='Supervised Learning';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'Unsupervised Learning', 'Clustering and dimensionality reduction', 'Video URL', 'https://www.youtube.com/watch?v=IUn8k5zSI6g', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='Machine Learning' AND m.module_title='Unsupervised Learning';

-- ── AIML Course ───────────────────────────────────────────────────────────────
INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'AI Overview', 'History and scope of Artificial Intelligence', 'Video URL', 'https://www.youtube.com/watch?v=ad79nYk2keg', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='AIML' AND m.module_title='AI Overview';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'Neural Networks Explained', 'Perceptron and activation functions', 'Video URL', 'https://www.youtube.com/watch?v=aircAruvnKk', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='AIML' AND m.module_title='Neural Networks';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'Deep Learning Basics', 'CNN, RNN and transformers introduction', 'Video URL', 'https://www.youtube.com/watch?v=6M5VXKLf4D4', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='AIML' AND m.module_title='Deep Learning';

-- ── PHP Course ────────────────────────────────────────────────────────────────
INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'PHP Basics', 'Syntax, variables and arrays in PHP', 'Video URL', 'https://www.youtube.com/watch?v=OK_JCtrrv-c', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='PHP' AND m.module_title='PHP Basics';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'PHP and MySQL CRUD', 'Create, Read, Update, Delete with PHP and MySQL', 'Video URL', 'https://www.youtube.com/watch?v=WGuyxaYDgJA', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='PHP' AND m.module_title='PHP and MySQL';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'PHP OOP', 'Classes, interfaces and traits in PHP', 'Video URL', 'https://www.youtube.com/watch?v=Anz0ArcQ5kI', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='PHP' AND m.module_title='PHP OOP';

-- ── JavaScript Course ─────────────────────────────────────────────────────────
INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'JavaScript Fundamentals', 'Variables, functions and DOM manipulation', 'Video URL', 'https://www.youtube.com/watch?v=W6NZfCO5SIk', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='javaScript' AND m.module_title='JS Fundamentals';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'ES6 Features', 'Arrow functions, promises and modules', 'Video URL', 'https://www.youtube.com/watch?v=NCwa_xi0Uuc', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='javaScript' AND m.module_title='ES6 Features';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'Async JavaScript', 'Callbacks, async/await and fetch API', 'Video URL', 'https://www.youtube.com/watch?v=_8gHHBlbziw', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='javaScript' AND m.module_title='Async JavaScript';

-- ── JSON Course ───────────────────────────────────────────────────────────────
INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'JSON Basics', 'JSON syntax and data structure', 'Video URL', 'https://www.youtube.com/watch?v=iiADhChRriM', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='Json' AND m.module_title='JSON Basics';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'JSON with JavaScript', 'Parsing and stringifying JSON in JavaScript', 'Video URL', 'https://www.youtube.com/watch?v=wI1CWzNtE-M', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='Json' AND m.module_title='JSON with JavaScript';

-- ── SQL Course ────────────────────────────────────────────────────────────────
INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'SQL Basics', 'SELECT, INSERT, UPDATE and DELETE statements', 'Video URL', 'https://www.youtube.com/watch?v=HXV3zeQKqGY', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='SQl' AND m.module_title='SQL Basics';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'SQL Joins and Subqueries', 'INNER JOIN, LEFT JOIN and subqueries', 'Video URL', 'https://www.youtube.com/watch?v=9yeOJ0ZMUYw', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='SQl' AND m.module_title='Joins and Subqueries';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'Stored Procedures', 'Procedures, functions and triggers in SQL', 'Video URL', 'https://www.youtube.com/watch?v=NrBJmtD0kEw', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='SQl' AND m.module_title='Stored Procedures';

-- ── Cloud Course ──────────────────────────────────────────────────────────────
INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'Cloud Computing Fundamentals', 'IaaS, PaaS and SaaS explained', 'Video URL', 'https://www.youtube.com/watch?v=M988_fsOSWo', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='cloud' AND m.module_title='Cloud Fundamentals';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'AWS Basics', 'EC2, S3 and RDS overview', 'Video URL', 'https://www.youtube.com/watch?v=ubCNZFXmczM', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='cloud' AND m.module_title='AWS Basics';

INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'Cloud Security', 'IAM, encryption and compliance', 'Video URL', 'https://www.youtube.com/watch?v=QqaewFkLkro', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='cloud' AND m.module_title='Cloud Security';

-- ── C Course ──────────────────────────────────────────────────────────────────
INSERT INTO learning_content (module_id, title, description, content_type, video_url, file_path, external_link, display_order)
SELECT m.module_id, 'Introduction to C Programming', 'Basics of C language syntax and structure', 'Video URL', 'https://www.youtube.com/watch?v=KJgsSFOSQv0', '', '', 1
FROM course_modules m INNER JOIN courses c ON m.course_id=c.course_id
WHERE c.course_title='c';

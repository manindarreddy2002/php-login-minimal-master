-- Quizzes for enrolled courses
-- course 1 (Testing) module 37
INSERT INTO quizzes (course_id, module_id, quiz_title, quiz_description, pass_marks, passing_percentage) VALUES (1,37,'Testing Fundamentals Quiz','Test your knowledge of software testing basics',50,50);
SET @q1 = LAST_INSERT_ID();
INSERT INTO quiz_questions (quiz_id,question,option1,option2,option3,option4,correct_option) VALUES
(@q1,'What is the purpose of software testing?','To write code','To find defects and ensure quality','To deploy applications','To design UI',2),
(@q1,'Which testing is done without executing code?','Unit Testing','Integration Testing','Static Testing','Performance Testing',3),
(@q1,'What is a test case?','A bug report','A set of conditions to verify a feature','A deployment script','A code review',2),
(@q1,'Which type of testing checks individual components?','System Testing','Acceptance Testing','Unit Testing','Regression Testing',3),
(@q1,'What does UAT stand for?','Unit Acceptance Testing','User Acceptance Testing','Unified Application Testing','User Application Test',2);

-- course 3 (Python) module 19
INSERT INTO quizzes (course_id, module_id, quiz_title, quiz_description, pass_marks, passing_percentage) VALUES (3,19,'Python Basics Quiz','Test your Python fundamentals',50,50);
SET @q2 = LAST_INSERT_ID();
INSERT INTO quiz_questions (quiz_id,question,option1,option2,option3,option4,correct_option) VALUES
(@q2,'Which keyword is used to define a function in Python?','func','def','function','define',2),
(@q2,'What is the output of print(type(10))?','<class int>','<class str>','<class float>','<type int>',1),
(@q2,'Which of these is a valid Python list?','(1,2,3)','[1,2,3]','{1,2,3}','<1,2,3>',2),
(@q2,'How do you start a comment in Python?','//','/*','#','--',3),
(@q2,'What does len([1,2,3]) return?','2','3','4','1',2);

-- course 4 (Dot Net) module 22
INSERT INTO quizzes (course_id, module_id, quiz_title, quiz_description, pass_marks, passing_percentage) VALUES (4,22,'Introduction to .NET Quiz','Test your .NET knowledge',50,50);
SET @q3 = LAST_INSERT_ID();
INSERT INTO quiz_questions (quiz_id,question,option1,option2,option3,option4,correct_option) VALUES
(@q3,'What does CLR stand for?','Common Language Runtime','Core Language Runtime','Common Logic Runtime','Central Language Runtime',1),
(@q3,'Which language is primarily used with .NET?','Java','Python','C#','Ruby',3),
(@q3,'What is the file extension for C# files?','.java','.cs','.cpp','.py',2),
(@q3,'What is ASP.NET used for?','Desktop apps','Mobile apps','Web applications','Database management',3),
(@q3,'Which company developed .NET?','Google','Apple','Microsoft','Oracle',3);

-- course 7 (Machine Learning) module 25
INSERT INTO quizzes (course_id, module_id, quiz_title, quiz_description, pass_marks, passing_percentage) VALUES (7,25,'ML Fundamentals Quiz','Test your ML knowledge',50,50);
SET @q4 = LAST_INSERT_ID();
INSERT INTO quiz_questions (quiz_id,question,option1,option2,option3,option4,correct_option) VALUES
(@q4,'What is supervised learning?','Learning without labels','Learning with labeled data','Learning by rewards','Learning from clusters',2),
(@q4,'Which of these is a regression algorithm?','K-Means','Decision Tree','Linear Regression','Apriori',3),
(@q4,'What is a feature in ML?','A bug','An input variable','An output label','A model parameter',2),
(@q4,'What does overfitting mean?','Model is too simple','Model performs well on training but poor on new data','Model ignores training data','Model has no parameters',2),
(@q4,'Which library is commonly used for ML in Python?','React','Django','Scikit-learn','Bootstrap',3);

-- course 8 (AIML) module 28
INSERT INTO quizzes (course_id, module_id, quiz_title, quiz_description, pass_marks, passing_percentage) VALUES (8,28,'AI Overview Quiz','Test your AI knowledge',50,50);
SET @q5 = LAST_INSERT_ID();
INSERT INTO quiz_questions (quiz_id,question,option1,option2,option3,option4,correct_option) VALUES
(@q5,'What does AI stand for?','Automated Intelligence','Artificial Intelligence','Applied Intelligence','Analytical Intelligence',2),
(@q5,'Who is known as the father of AI?','Alan Turing','John McCarthy','Elon Musk','Bill Gates',2),
(@q5,'Which of these is an AI application?','Spreadsheet','Chess-playing program','Text editor','Calculator',2),
(@q5,'What is a neural network inspired by?','Computer circuits','The human brain','Database tables','File systems',2),
(@q5,'What is NLP?','Network Layer Protocol','Natural Language Processing','Neural Learning Process','Numeric Logic Programming',2);

-- course 9 (PHP) module 31
INSERT INTO quizzes (course_id, module_id, quiz_title, quiz_description, pass_marks, passing_percentage) VALUES (9,31,'PHP Basics Quiz','Test your PHP knowledge',50,50);
SET @q6 = LAST_INSERT_ID();
INSERT INTO quiz_questions (quiz_id,question,option1,option2,option3,option4,correct_option) VALUES
(@q6,'What does PHP stand for?','Personal Home Page','PHP: Hypertext Preprocessor','Private Hypertext Processor','Public Home Page',2),
(@q6,'How do you start a PHP block?','<php>','<?php','<script php>','[php]',2),
(@q6,'Which function outputs text in PHP?','console.log()','print_r()','echo','alert()',3),
(@q6,'How do you declare a variable in PHP?','var x','let x','$x','x =',3),
(@q6,'Which superglobal holds POST data?','$_GET','$_POST','$_SESSION','$_SERVER',2);

-- course 10 (JavaScript) module 34
INSERT INTO quizzes (course_id, module_id, quiz_title, quiz_description, pass_marks, passing_percentage) VALUES (10,34,'JS Fundamentals Quiz','Test your JavaScript knowledge',50,50);
SET @q7 = LAST_INSERT_ID();
INSERT INTO quiz_questions (quiz_id,question,option1,option2,option3,option4,correct_option) VALUES
(@q7,'Which keyword declares a block-scoped variable?','var','let','function','const',2),
(@q7,'What does DOM stand for?','Document Object Model','Data Object Model','Document Oriented Model','Dynamic Object Model',1),
(@q7,'Which method adds an element to the end of an array?','push()','pop()','shift()','unshift()',1),
(@q7,'What is the result of typeof null?','null','undefined','object','string',3),
(@q7,'Which company created JavaScript?','Microsoft','Google','Netscape','Apple',3);

-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS institute;
USE institute;

-- 1. جدول الأدوار (مثل: مدير، موظف، طالب)
CREATE TABLE roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role_name VARCHAR(50) -- يحدد صلاحيات المستخدم
);

-- 2. جدول المستخدمين (البيانات الأساسية للدخول)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100),
    password VARCHAR(255),
    role_id INT, -- ربط المستخدم بدور معين
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

-- 3. جدول الأقسام
CREATE TABLE departments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100)
);

-- 4. جدول البرامج (مثل: دبلوم تقني، بكالوريوس)
CREATE TABLE programs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    program_name VARCHAR(100),
    department_id INT, -- البرنامج يتبع لقسم معين
    FOREIGN KEY (department_id) REFERENCES departments(id)
);

-- 5. جدول الطلاب
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(150),
    user_id INT, -- كل طالب له حساب مستخدم
    program_id INT, -- الطالب يتبع لبرنامج دراسي
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (program_id) REFERENCES programs(id)
);

-- 6. جدول المدرسين
CREATE TABLE instructors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150),
    user_id INT, -- المدرس له حساب مستخدم أيضاً
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- 7. جدول الكورسات
CREATE TABLE courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_name VARCHAR(100),
    program_id INT, -- الكورس ينتمي لبرنامج معين
    FOREIGN KEY (program_id) REFERENCES programs(id)
);

-- 8. جدول مدرسي الكورسات (علاقة متعدد لمتعدد)
CREATE TABLE course_instructors (
    course_id INT,
    instructor_id INT,
    PRIMARY KEY (course_id, instructor_id),
    FOREIGN KEY (course_id) REFERENCES courses(id),
    FOREIGN KEY (instructor_id) REFERENCES instructors(id)
);

-- 9. جدول التسجيلات (ربط الطالب بالكورس)
CREATE TABLE enrollments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    course_id INT,
    status VARCHAR(20), -- (نشط، مكتمل، منسحب)
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (course_id) REFERENCES courses(id)
);

-- 10. جدول جلسات الكورس (المواعيد والمحاضرات)
CREATE TABLE course_sessions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT,
    session_date DATETIME,
    room_number VARCHAR(20),
    FOREIGN KEY (course_id) REFERENCES courses(id)
);

-- 11. جدول الحضور
CREATE TABLE attendance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    session_id INT,
    is_present BOOLEAN, -- (1 حاضر، 0 غائب)
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (session_id) REFERENCES course_sessions(id)
);

-- 12. جدول ملفات الكورس (الملازم والمراجع)
CREATE TABLE course_files (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT,
    file_path VARCHAR(255),
    file_type VARCHAR(50),
    FOREIGN KEY (course_id) REFERENCES courses(id)
);

-- 13. جدول بنود التقييم (واجب، امتحان ميد، امتحان نهائي)
CREATE TABLE grade_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT,
    item_name VARCHAR(100),
    max_score INT,
    FOREIGN KEY (course_id) REFERENCES courses(id)
);

-- 14. جدول الدرجات (الدرجة الفعلية لكل طالب)
CREATE TABLE grades (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    grade_item_id INT,
    earned_score DECIMAL(5,2),
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (grade_item_id) REFERENCES grade_items(id)
);

-- 1. إضافة الأدوار الأساسية
INSERT INTO roles (role_name) VALUES 
('مدير النظام'), -- المعرف (ID) سيكون 1
('طالب'),        -- المعرف (ID) سيكون 2
('مدرس');        -- المعرف (ID) سيكون 3

-- 2. إضافة الأقسام العلمية
INSERT INTO departments (name) VALUES 
('قسم تقنية المعلومات'), -- ID: 1
('قسم إدارة الأعمال');   -- ID: 2

-- 3. إضافة البرامج الدراسية التابعة للأقسام
INSERT INTO programs (program_name, department_id) VALUES 
('بكالوريوس علوم الحاسب', 1), -- يتبع لقسم IT
('دبلوم المحاسبة المالي', 2);  -- يتبع لقسم الإدارة

-- 4. إضافة مستخدمين (حسابات الدخول)
INSERT INTO users (username, password, role_id) VALUES 
('ahmed_user', 'pass123', 2), -- طالب اسمه أحمد
('sara_user', 'pass456', 2),  -- طالبة اسمها سارة
('dr_khaled', 'doc789', 3),   -- مدرس اسمه خالد
('dr_mona', 'doc321', 3);     -- مدرسة اسمها منى

-- 5. إضافة بيانات المدرسين
INSERT INTO instructors (name, user_id) VALUES 
('د. خالد المنصور', 3), -- مرتبط بحساب dr_khaled
('د. منى السعيد', 4);    -- مرتبط بحساب dr_mona

-- 6. إضافة بيانات الطلاب
INSERT INTO students (full_name, user_id, program_id) VALUES 
('أحمد علي حسن', 1, 1),   -- طالب في برنامج الحاسب
('سارة محمد يوسف', 2, 2); -- طالبة في برنامج المحاسبة

-- 7. إضافة الكورسات
INSERT INTO courses (course_name, program_id) VALUES 
('أساسيات قواعد البيانات', 1), -- كورس لبرنامج الحاسب
('مبادئ المحاسبة', 2);         -- كورس لبرنامج المحاسبة

-- 8. تعيين المدرسين للكورسات (الجدول الوسيط)
INSERT INTO course_instructors (course_id, instructor_id) VALUES 
(1, 1), -- د. خالد يدرس قواعد البيانات
(2, 2); -- د. منى تدرس المحاسبة

-- 9. تسجيل الطلاب في الكورسات
INSERT INTO enrollments (student_id, course_id, status) VALUES 
(1, 1, 'نشط'), -- أحمد مسجل في قواعد البيانات
(2, 2, 'نشط'); -- سارة مسجلة في المحاسبة

-- 10. إنشاء جلسات (محاضرات)
INSERT INTO course_sessions (course_id, session_date, room_number) VALUES 
(1, '2023-12-01 08:00:00', 'قاعة 101'), -- محاضرة قواعد بيانات
(2, '2023-12-01 10:00:00', 'قاعة 205'); -- محاضرة محاسبة

-- 11. تسجيل الحضور
INSERT INTO attendance (student_id, session_id, is_present) VALUES 
(1, 1, 1), -- أحمد حضر المحاضرة (1 تعني نعم)
(2, 2, 0); -- سارة غابت عن المحاضرة (0 تعني لا)

-- 12. إضافة ملفات للكورسات
INSERT INTO course_files (course_id, file_path, file_type) VALUES 
(1, 'uploads/db_intro.pdf', 'PDF'),
(2, 'uploads/accounting_basics.docx', 'DOCX');



جدول الصلاحيات
CREATE TABLE IF NOT EXISTS roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50)
);

دول المستخدمين
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    role VARCHAR(50)
);

جدول الأرشيف
CREATE TABLE IF NOT EXISTS students_archive (
    student_id INT,
    student_number VARCHAR(50),
    deleted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

الفهرس
ALTER TABLE students
ADD INDEX idx_student_id(id);


فحص البيانات 
ALTER TABLE grades   
ADD CONSTRAINT check_max_earned_score
CHECK (earned_score <= 100) ;

فحص
ALTER TABLE users   
ADD CONSTRAINT check_password_length   
CHECK (LENGTH(password) >= 6) ;


جدول وهمي فيو
DROP VIEW IF EXISTS simple_grades;
CREATE VIEW simple_grades AS
SELECT students.full_name, courses.course_name, grades.earned_score
FROM students, grades, grade_items, courses
WHERE students.id = grades.student_id
  AND grades.grade_item_id = grade_items.id
  AND grade_items.course_id = courses.id;

ترايجر
DELIMITER //

CREATE TRIGGER log_new_student
AFTER INSERT ON students
FOR EACH ROW
BEGIN
    INSERT INTO system_archives (user_id, action_description, table_name, operation_type)
    VALUES (1, 'تم إضافة طالب جديد', 'students', 'INSERT');
END //

DELIMITER ;

Procedure__________
DELIMITER //

CREATE PROCEDURE my_procedure()
BEGIN
    SELECT * FROM students;
END //

DELIMITER ;

اخر سؤال
-- حذف الـ Triggers القديمة إذا كانت موجودة
DROP TRIGGER IF EXISTS trg_log_add;
DROP TRIGGER IF EXISTS trg_log_del;

-- إنشاء جدول تسجيل الأحداث (إن لم يكن موجود)

CREATE TABLE audit_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_name VARCHAR(100),
    column_name VARCHAR(100),
    old_value TEXT,
    new_value TEXT,
    changed_by VARCHAR(100),
    changed_at DATETIME DEFAULT CURRENT_TIMESTAMP
);


--مثال


DELIMITER $$

CREATE TRIGGER trg_users_update
AFTER UPDATE ON users
FOR EACH ROW
BEGIN
    IF OLD.username <> NEW.username THEN
        INSERT INTO audit_log (
            table_name,
            column_name,
            old_value,
            new_value,
            changed_by
        )
        VALUES (
            'users',
            'username',
            OLD.username,
            NEW.username,
            USER()
        );
    END IF;
END$$

DELIMITER ;






CREATE TABLE IF NOT EXISTS simple_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_desc TEXT,
    event_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

DELIMITER //
-- Trigger بعد إضافة سجل
CREATE TRIGGER trg_log_add AFTER INSERT ON students
FOR EACH ROW
BEGIN
    INSERT INTO simple_log(event_desc) VALUES (CONCAT('تم إضافة طالب: ', NEW.full_name));
END;
//
-- Trigger بعد حذف سجل
CREATE TRIGGER trg_log_del AFTER DELETE ON students
FOR EACH ROW
BEGIN
    INSERT INTO simple_log(event_desc) VALUES (CONCAT('تم حذف طالب: ', OLD.full_name));
END;
//
DELIMITER ;

--ربط المستخدمين بالأدوار
ALTER TABLE users
ADD CONSTRAINT fk_users_roles
FOREIGN KEY (role_id)
REFERENCES roles(id);

--ربط الأدوار بالصلاحيات --(جدول وسيط)
ALTER TABLE role_permissions
ADD CONSTRAINT fk_rp_roles
FOREIGN KEY (role_id)
REFERENCES roles(id);

ALTER TABLE role_permissions
ADD CONSTRAINT fk_rp_permissions
FOREIGN KEY (permission_id)
REFERENCES permissions(id);


--ربط سجل الأحداث بالمستخدمين
ALTER TABLE audit_logs
ADD CONSTRAINT fk_logs_users
FOREIGN KEY (user_id)
REFERENCES users(id);


--تقرير الكل
SELECT event_desc, event_time
FROM simple_log
ORDER BY event_time DESC;

--تقرير مستخدم واحد
SELECT event_desc, event_time
FROM simple_log
WHERE event_desc LIKE '%ahmed_user%';

create database payrodbm;
use payrodbm;
-- users table (for authentication)
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);

-- employee table
CREATE TABLE employee (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  department VARCHAR(50),
  position VARCHAR(50),
  salary DECIMAL(10,2) NOT NULL,
  join_date DATE
);

-- attendance table
CREATE TABLE attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  emp_id INT,
  date DATE,
  status ENUM('Present','Absent') DEFAULT 'Present'
);

-- allowances table
CREATE TABLE allowances (
  id INT AUTO_INCREMENT PRIMARY KEY,
  emp_id INT,
  description VARCHAR(100),
  amount DECIMAL(10,2)
);

-- deductions table
CREATE TABLE deductions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  emp_id INT,
  description VARCHAR(100),
  amount DECIMAL(10,2)
);

CREATE TABLE feedbacks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    useremail VARCHAR(150) NOT NULL,
    msg TEXT NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

select *from users; -- 123456
select *from employee;
select *from attendance;
select *from allowances;
select *from deductions;
select *from feedbacks;

delete from employee where id=1;
ALTER TABLE attendance ADD CONSTRAINT unique_attendance UNIQUE (id, date);
ALTER TABLE employee AUTO_INCREMENT = 1;


-- Insert a new employee
INSERT INTO employee (name, department, position, salary, join_date)
VALUES ('Asha Sharma', 'Finance', 'Accountant', 45000.00, '2024-04-01');

--  Update employee salary
UPDATE employee SET salary = 48000.00 WHERE id = 3;

--  Delete an employee (will cascade delete attendance/allowances/deductions if FK with ON DELETE CASCADE is in place)
DELETE FROM employee WHERE id = 7;

--  Add an attendance record (use prepared statements in app code; shown raw here)
INSERT INTO attendance (emp_id, date, status) VALUES (3, '2025-11-05', 'Present');

--  Add allowance / deduction
INSERT INTO allowances (emp_id, description, amount) VALUES (3, 'Performance Bonus', 2500.00);
INSERT INTO deductions (emp_id, description, amount) VALUES (3, 'Advance Repayment', 500.00);

--  Submit feedback
INSERT INTO feedbacks (username, useremail, msg) VALUES ('Ramesh', 'r@ex.com', 'Site feedback here');

--  Get all employees
SELECT * FROM employee ORDER BY name;

--  Get attendance for a specific date
SELECT a.id, a.emp_id, e.name, a.date, a.status
FROM attendance a
JOIN employee e ON e.id = a.emp_id
WHERE a.date = '2025-11-05'
ORDER BY e.name;

--  Get allowances for an employee
SELECT * FROM allowances WHERE emp_id = 3 ORDER BY id DESC;

--  Recent feedbacks (last 30 days)
SELECT * FROM feedbacks WHERE submitted_at >= CURDATE() - INTERVAL 30 DAY ORDER BY submitted_at DESC;

--  Monthly attendance summary per employee (count of present/absent in month)
SELECT
  e.id AS emp_id,
  e.name,
  SUM(case when a.status = 'Present' then 1 else 0 end) AS present_count,
  SUM(case when a.status = 'Absent' then 1 else 0 end) AS absent_count
FROM employee e
LEFT JOIN attendance a ON a.emp_id = e.id AND a.date BETWEEN '2025-11-01' AND '2025-11-30'
GROUP BY e.id, e.name
ORDER BY e.name;

--  Salary calculation for a month:
-- (base salary) + total allowances - total deductions
SELECT
  e.id,
  e.name,
  e.salary AS base_salary,
  IFNULL(SUM(al.amount), 0) AS total_allowances,
  IFNULL(SUM(d.amount), 0) AS total_deductions,
  (e.salary + IFNULL(SUM(al.amount),0) - IFNULL(SUM(d.amount),0)) AS net_pay
FROM employee e
LEFT JOIN allowances al ON al.emp_id = e.id /* optionally add date filter if allowances have date column */
LEFT JOIN deductions d ON d.emp_id = e.id
GROUP BY e.id, e.name, e.salary
ORDER BY e.name;

--  Daily present employees list
SELECT e.id, e.name
FROM attendance a
JOIN employee e ON e.id = a.emp_id
WHERE a.date = '2025-11-05' AND a.status = 'Present'
ORDER BY e.name;

--  Employees without attendance for a given date (useful to mark absentees)
SELECT e.id, e.name
FROM employee e
LEFT JOIN attendance a ON a.emp_id = e.id AND a.date = '2025-11-05'
WHERE a.id IS NULL
ORDER BY e.name;




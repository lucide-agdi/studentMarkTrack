	CREATE DATABASE student_management_system;
	USE student_management_system;

	-- creating tables
	CREATE TABLE `user`(user_id int auto_increment PRIMARY KEY,username varchar(200) not null UNIQUE,password VARCHAR(200) NOT NULL);
	CREATE TABLE student(student_id int auto_increment PRIMARY KEY,firstname varchar (200),lastname varchar (200),gender enum("M","F"),birthdate date DEFAULT CURRENT_DATE);
	CREATE TABLE subject(subject_id int auto_increment PRIMARY KEY,subject_name varchar (200) UNIQUE);
	CREATE TABLE grades(grade_idint int auto_increment PRIMARY KEY,student_id INT,subject_id INT,grades INT, FOREIGN KEY(student_id) REFERENCES student(student_id) ON DELETE CASCADE ON UPDATE CASCADE,FOREIGN KEY(subject_id) REFERENCES subject(subject_id));	

	
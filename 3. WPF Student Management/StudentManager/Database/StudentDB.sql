IF DB_ID(N'StudentDB') IS NULL
BEGIN
    CREATE DATABASE StudentDB;
END;
GO

USE StudentDB;
GO

IF OBJECT_ID(N'dbo.Students', N'U') IS NOT NULL
BEGIN
    DROP TABLE dbo.Students;
END;
GO

CREATE TABLE dbo.Students
(
    Id INT IDENTITY(1, 1) PRIMARY KEY,
    NIM VARCHAR(20) NOT NULL,
    Nama VARCHAR(100) NOT NULL,
    Jurusan VARCHAR(100) NOT NULL,
    Gender VARCHAR(20) NOT NULL,
    Email VARCHAR(100) NULL
);
GO

INSERT INTO dbo.Students (NIM, Nama, Jurusan, Gender, Email)
VALUES
    ('23001', 'Budi Santoso', 'Informatika', 'Laki-laki', 'budi@gmail.com'),
    ('23002', 'Siti Aminah', 'Sistem Informasi', 'Perempuan', 'siti@gmail.com'),
    ('23003', 'Andi Wijaya', 'Informatika', 'Laki-laki', 'andi@gmail.com'),
    ('23004', 'Rina Sari', 'Sistem Informasi', 'Perempuan', 'rina@gmail.com');
GO

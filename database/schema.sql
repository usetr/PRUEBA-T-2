-- Database Schema for Document Registration CRUD
-- Database name: documentos_db

CREATE DATABASE IF NOT EXISTS documentos_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE documentos_db;

-- Table: PRO_PROCESO (Process table)
CREATE TABLE IF NOT EXISTS pro_proceso (
    pro_id INT AUTO_INCREMENT PRIMARY KEY,
    pro_nombre VARCHAR(100) NOT NULL,
    pro_prefijo VARCHAR(10) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: TIP_TIPO_DOC (Document Type table)
CREATE TABLE IF NOT EXISTS tip_tipo_doc (
    tip_id INT AUTO_INCREMENT PRIMARY KEY,
    tip_nombre VARCHAR(100) NOT NULL,
    tip_prefijo VARCHAR(10) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: DOC_DOCUMENTO (Document table)
CREATE TABLE IF NOT EXISTS doc_documento (
    doc_id INT AUTO_INCREMENT PRIMARY KEY,
    doc_nombre VARCHAR(255) NOT NULL,
    doc_codigo VARCHAR(50) NOT NULL UNIQUE,
    doc_contenido TEXT,
    doc_id_tipo INT NOT NULL,
    doc_id_proceso INT NOT NULL,
    doc_fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    doc_fecha_actualizacion DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (doc_id_tipo) REFERENCES tip_tipo_doc(tip_id),
    FOREIGN KEY (doc_id_proceso) REFERENCES pro_proceso(pro_id),
    INDEX idx_codigo (doc_codigo),
    INDEX idx_tipo_proceso (doc_id_tipo, doc_id_proceso)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data for PRO_PROCESO (5 processes)
INSERT INTO pro_proceso (pro_nombre, pro_prefijo) VALUES 
('Ingeniería', 'ING'),
('Recursos Humanos', 'RRHH'),
('Contabilidad', 'CONT'),
('Mercadeo', 'MKT'),
('Operaciones', 'OP');

-- Seed data for TIP_TIPO_DOC (5 document types)
INSERT INTO tip_tipo_doc (tip_nombre, tip_prefijo) VALUES 
('Instructivo', 'INS'),
('Procedimiento', 'PROC'),
('Política', 'POL'),
('Manual', 'MAN'),
('Formato', 'FORM');

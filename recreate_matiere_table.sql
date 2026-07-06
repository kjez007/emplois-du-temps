-- Supprimer l'ancienne table si elle existe
DROP TABLE IF EXISTS matiere;

-- Création de la table matiere avec le bon type pour schedule
CREATE TABLE matiere (
    id INT AUTO_INCREMENT NOT NULL,
    student_id INT DEFAULT NULL,
    name VARCHAR(255) NOT NULL,
    schedule TIME NOT NULL,
    professor_name VARCHAR(255) NOT NULL,
    total_sessions INT NOT NULL,
    current_session INT NOT NULL,
    day_of_week VARCHAR(50) NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    PRIMARY KEY(id)
) DEFAULT CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE = InnoDB;

-- Ajout de l'index pour la relation avec student
CREATE INDEX IDX_AE8F9C739395C3F3 ON matiere (student_id);

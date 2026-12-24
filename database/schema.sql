CREATE TABLE alumni_profiles (
    id_alumni SERIAL PRIMARY KEY,
    id_user INTEGER UNIQUE NOT NULL REFERENCES users(id_user),
    formation VARCHAR(150),
    universite VARCHAR(150),
    annee_diplome INTEGER,
    poste_actuel VARCHAR(150),
    entreprise_actuelle VARCHAR(150),
    experience TEXT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
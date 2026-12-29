CREATE TABLE person (
    id integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name varchar(80) NOT NULL
);
INSERT INTO person (name) VALUES ('Анна'), ('Михаил'), ('София');

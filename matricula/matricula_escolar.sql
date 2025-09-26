CREATE DATABASE matricula_escolar;
USE matricula_escolar;

-- ENDEREÇO
CREATE TABLE endereco (
    id_endereco INT AUTO_INCREMENT PRIMARY KEY,
    logradouro VARCHAR(100),
    numero VARCHAR(10),
    complemento VARCHAR(50),
    bairro VARCHAR(50),
    cidade VARCHAR(50),
    uf CHAR(2),
    cep VARCHAR(10)
);

-- ALUNO
CREATE TABLE aluno (
    id_aluno INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    cpf VARCHAR(14) UNIQUE,
    data_nasc DATE,
    sexo CHAR(1),
    email VARCHAR(100),
    telefone VARCHAR(20),
    id_endereco INT,
    FOREIGN KEY (id_endereco) REFERENCES endereco(id_endereco)
);

-- RESPONSÁVEL
CREATE TABLE responsavel (
    id_resp INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    cpf VARCHAR(14) UNIQUE,
    parentesco VARCHAR(50),
    email VARCHAR(100),
    telefone VARCHAR(20),
    id_endereco INT,
    FOREIGN KEY (id_endereco) REFERENCES endereco(id_endereco)
);

-- ALUNO_RESPONSAVEL (tabela associativa)
CREATE TABLE aluno_responsavel (
    id_aluno INT,
    id_resp INT,
    tipo ENUM('legal','financeiro'),
    responsavel_financeiro BOOLEAN,
    PRIMARY KEY (id_aluno, id_resp),
    FOREIGN KEY (id_aluno) REFERENCES aluno(id_aluno),
    FOREIGN KEY (id_resp) REFERENCES responsavel(id_resp)
);

-- PROFESSOR
CREATE TABLE professor (
    id_prof INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    cpf VARCHAR(14) UNIQUE,
    email VARCHAR(100),
    telefone VARCHAR(20),
    id_endereco INT,
    FOREIGN KEY (id_endereco) REFERENCES endereco(id_endereco)
);

-- CURSO
CREATE TABLE curso (
    id_curso INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    nivel ENUM('tecnico','medio','superior'),
    carga_horaria INT
);

-- DISCIPLINA
CREATE TABLE disciplina (
    id_disc INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    carga_horaria INT
);

-- CURSO_DISCIPLINA (tabela associativa)
CREATE TABLE curso_disciplina (
    id_curso INT,
    id_disc INT,
    periodo VARCHAR(20),
    obrigatoria BOOLEAN,
    PRIMARY KEY (id_curso, id_disc),
    FOREIGN KEY (id_curso) REFERENCES curso(id_curso),
    FOREIGN KEY (id_disc) REFERENCES disciplina(id_disc)
);

-- TURMA
CREATE TABLE turma (
    id_turma INT AUTO_INCREMENT PRIMARY KEY,
    id_curso INT,
    codigo VARCHAR(20),
    turno VARCHAR(20),
    ano INT,
    semestre INT,
    vagas INT,
    FOREIGN KEY (id_curso) REFERENCES curso(id_curso)
);

-- OFERTA
CREATE TABLE oferta (
    id_oferta INT AUTO_INCREMENT PRIMARY KEY,
    id_turma INT,
    id_disc INT,
    id_prof INT,
    ano INT,
    semestre INT,
    FOREIGN KEY (id_turma) REFERENCES turma(id_turma),
    FOREIGN KEY (id_disc) REFERENCES disciplina(id_disc),
    FOREIGN KEY (id_prof) REFERENCES professor(id_prof)
);

-- MATRÍCULA
CREATE TABLE matricula (
    id_matricula INT AUTO_INCREMENT PRIMARY KEY,
    id_aluno INT,
    id_turma INT,
    numero VARCHAR(20) UNIQUE,
    data DATE,
    situacao VARCHAR(20),
    FOREIGN KEY (id_aluno) REFERENCES aluno(id_aluno),
    FOREIGN KEY (id_turma) REFERENCES turma(id_turma)
);

-- MATRÍCULA_ITEM
CREATE TABLE matricula_item (
    id_matricula INT,
    id_oferta INT,
    status ENUM('cursando','aprovado','reprovado'),
    PRIMARY KEY (id_matricula, id_oferta),
    FOREIGN KEY (id_matricula) REFERENCES matricula(id_matricula),
    FOREIGN KEY (id_oferta) REFERENCES oferta(id_oferta)
);

-- AVALIAÇÃO
CREATE TABLE avaliacao (
    id_avaliacao INT AUTO_INCREMENT PRIMARY KEY,
    id_oferta INT,
    titulo VARCHAR(100),
    peso DECIMAL(5,2),
    data DATE,
    FOREIGN KEY (id_oferta) REFERENCES oferta(id_oferta)
);

-- NOTA
CREATE TABLE nota (
    id_matricula INT,
    id_avaliacao INT,
    nota DECIMAL(4,2),
    PRIMARY KEY (id_matricula, id_avaliacao),
    FOREIGN KEY (id_matricula) REFERENCES matricula(id_matricula),
    FOREIGN KEY (id_avaliacao) REFERENCES avaliacao(id_avaliacao)
);

-- FREQUÊNCIA
CREATE TABLE frequencia (
    id_matricula INT,
    id_oferta INT,
    data DATE,
    presente BOOLEAN,
    PRIMARY KEY (id_matricula, id_oferta, data),
    FOREIGN KEY (id_matricula) REFERENCES matricula(id_matricula),
    FOREIGN KEY (id_oferta) REFERENCES oferta(id_oferta)
);

-- PAGAMENTO
CREATE TABLE pagamento (
    id_pagto INT AUTO_INCREMENT PRIMARY KEY,
    id_matricula INT,
    competencia VARCHAR(10),
    valor DECIMAL(10,2),
    status VARCHAR(20),
    data_venc DATE,
    data_pagto DATE,
    meio VARCHAR(50),
    FOREIGN KEY (id_matricula) REFERENCES matricula(id_matricula)
);

insert into endereco (logradouro, numero, complemento, bairro, cidade, uf, cep) values
('Rua A', '101', null, 'Centro', 'São Paulo', 'SP', '01001000'),
('Rua B', '202', 'Ap 5', 'Jardim', 'Rio de Janeiro', 'RJ', '20020000'),
('Av Central', '300', null, 'Boa Vista', 'Recife', 'PE', '50030000'),
('Travessa Azul', '15', null, 'Liberdade', 'Salvador', 'BA', '40045000'),
('Rua Verde', '77', 'Casa', 'Industrial', 'Belo Horizonte', 'MG', '30190000');

alter table aluno modify telefone varchar(20);
insert into aluno (nome, cpf, data_nasc, sexo, email, telefone, id_endereco) values
('Ana Souza', '11111111111', '2005-03-10', 'f', 'ana@email.com', '11988887777', 1),
('Bruno Lima', '22222222222', '2004-07-22', 'm', 'bruno@email.com', '21999998888', 2),
('Carlos Mendes', '33333333333', '2006-01-15', 'm', 'carlos@email.com', '81912341234', 3),
('Daniela Rocha', '44444444444', '2005-11-05', 'f', 'dani@email.com', '71933334444', 4),
('Eduardo Alves', '55555555555', '2004-08-30', 'm', 'edu@email.com', '31944445555', 5);

alter table responsavel modify telefone varchar(20);
insert into responsavel (nome, cpf, parentesco, email, telefone, id_endereco) values
('Maria Souza', '66666666666', 'mãe', 'maria@email.com', '11911112222', 1),
('João Lima', '77777777777', 'pai', 'joao@email.com', '21922223333', 2),
('Fernanda Mendes', '88888888888', 'mãe', 'fernanda@email.com', '81933334444', 3),
('Roberto Rocha', '99999999999', 'pai', 'roberto@email.com', '71955556666', 4),
('Patricia Alves', '10101010101', 'mãe', 'patricia@email.com', '31977778888', 5);

insert into aluno_responsavel values
(1,1,'legal',true),
(2,2,'financeiro',true),
(3,3,'legal',false),
(4,4,'financeiro',true),
(5,5,'legal',true);

insert into professor (nome, cpf, email, telefone, id_endereco) values
('Prof. Marcos', '12121212121', 'marcos@email.com', '11955556666', 1),
('Prof. Julia', '13131313131', 'julia@email.com', '21966667777', 2),
('Prof. Pedro', '14141414141', 'pedro@email.com', '81977778888', 3),
('Prof. Carla', '15151515151', 'carla@email.com', '71988889999', 4),
('Prof. Tiago', '16161616161', 'tiago@email.com', '31999990000', 5);

insert into curso (nome, nivel, carga_horaria) values
('Informática', 'técnico', 1200),
('Administração', 'técnico', 1000),
('Engenharia', 'superior', 3600),
('Nutrição', 'superior', 3200),
('Ensino Médio', 'médio', 2400);

insert into disciplina (nome, carga_horaria) values
('Matemática', 80),
('Português', 80),
('Programação', 100),
('Biologia', 70),
('Gestão Empresarial', 90);

insert into curso_disciplina values
(1,3,'1',true),
(2,5,'1',true),
(3,1,'1',true),
(4,4,'2',true),
(5,2,'1',true);

insert into turma (id_curso, codigo, turno, ano, semestre, vagas) values
(1,'INF01','manha',2025,1,40),
(2,'ADM01','noite',2025,1,35),
(3,'ENG01','integral',2025,1,50),
(4,'NUT01','tarde',2025,1,30),
(5,'MED01','manha',2025,1,45);

insert into oferta (id_turma, id_disc, id_prof, ano, semestre) values
(1,3,1,2025,1),
(2,5,2,2025,1),
(3,1,3,2025,1),
(4,4,4,2025,1),
(5,2,5,2025,1);

insert into matricula (id_aluno, id_turma, numero, data, situacao) values
(1,1,'001','2025-02-01','ativa'),
(2,2,'002','2025-02-01','ativa'),
(3,3,'003','2025-02-01','ativa'),
(4,4,'004','2025-02-01','ativa'),
(5,5,'005','2025-02-01','ativa');

insert into matricula_item values
(1,1,'cursando'),
(2,2,'cursando'),
(3,3,'cursando'),
(4,4,'cursando'),
(5,5,'cursando');

insert into avaliacao (id_oferta, titulo, peso, data) values
(1,'Prova 1',2.0,'2025-03-10'),
(2,'Trabalho 1',1.5,'2025-03-15'),
(3,'Prova 1',2.0,'2025-03-20'),
(4,'Relatório',1.0,'2025-03-25'),
(5,'Prova 1',2.0,'2025-03-30');

insert into nota values
(1,1,8.5),
(2,2,7.0),
(3,3,9.0),
(4,4,6.5),
(5,5,8.0);

insert into frequencia values
(1,1,'2025-03-01',true),
(2,2,'2025-03-01',true),
(3,3,'2025-03-01',false),
(4,4,'2025-03-01',true),
(5,5,'2025-03-01',true);

insert into pagamento (id_matricula, competencia, valor, status, data_venc, data_pagto, meio) values
(1,'02/2025',500.00,'pago','2025-02-10','2025-02-09','pix'),
(2,'02/2025',450.00,'pendente','2025-02-10',null,'boleto'),
(3,'02/2025',600.00,'pago','2025-02-10','2025-02-08','cartão'),
(4,'02/2025',550.00,'atrasado','2025-02-10',null,'boleto'),
(5,'02/2025',400.00,'pago','2025-02-10','2025-02-09','dinheiro');
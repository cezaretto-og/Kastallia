create database kastallia;
use kastallia;

create table cadastro (
id int auto_increment primary key,
cpf char (11) not null unique,
nome varchar(50) not null,
email varchar (50) not null,
senha varchar (250) not null,
endereco varchar (250) not null,
telefone char (15) not null
);
select * from cadastro
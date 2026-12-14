create database joseQuisbertGuia2;
use joseQuisbertGuia2;

create table productos(
id_producto int auto_increment primary key,
descripcion varchar(30),
precio float);

create table roles(
rol tinyint primary key,
descripcion varchar(20));

insert into roles values
(1,"admin"),
(2,"empleado");

create table usuarios(
id_usuario int auto_increment primary key,
nombre varchar(30),
apellido varchar(30),
usuario varchar(30) unique,
contra varchar(30),
rol tinyint,
foreign key(rol) references roles(rol));

insert into usuarios (nombre, apellido, usuario, contra, rol) values
("Jose", "Quisbert", "josequis", "josequis123", 1),
("Ignacio", "Lopez", "ignalopez", "ignalopez123", 2);

alter table productos add nombre varchar(30);

alter table productos modify column nombre varchar(30) after id_producto;
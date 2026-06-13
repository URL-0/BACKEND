create DATABASE PELUQUERIABD;

use PELUQUERIABD;

create table PELUQUERO (
     cedula_pk char(4) not null primary key,
     pel_nom varchar(100) not null,
     pel_edad integer not null,
     pel_direc varchar(500) not null,
     pel_tel varchar(9)
     );
insert into PELUQUERO values('P001','Juan Perez',34,'av Lima 123','956320241');

          
('P002', 'Carlos Mendoza', 34, 'av Lima 123', '987654321'),

           ('P003', 'María Flores', 24, 'av Los Olvios 321', '912345678'),

           ('P004', 'José Ramírez', 41, 'av Pacasmayo 333', '998765432'),

           ('P005', 'Ana Gutiérrez', 30, 'av Martin 451', '923456789'),

           ('P006', 'Luis Vargas', 22, 'av 5 de mayo', '976543210'),

           ('P007', 'Carmen Ortiz', 20, 'av Tauro 501', '934567890'),

('P008', 'Diego Salazar', 20, 'av Las Flores 341', '951789456'),

('P009', 'Valeria Torres', 30, 'av Independencia', '963258147'),
('P010', 'Andrés Paredes', 23, 'av Chorrillos 401', '942813675');
INSERT INTO PELUQUERO VALUES ('P011','Maria Lopez',28,'Av Arequipa 456','956320242');



INSERT INTO PELUQUERO VALUES ('P012','Carlos Diaz',31,'Jr Cusco 789','956320243');



INSERT INTO PELUQUERO VALUES ('P013','Ana Torres',25,'Av Grau 321','956320244');



INSERT INTO PELUQUERO VALUES ('P014','Luis Ramos',40,'Calle Piura 654','956320245');



INSERT INTO PELUQUERO VALUES ('P015','Sofia Castro',29,'Av Tacna 987','956320246');



INSERT INTO PELUQUERO VALUES ('P016','Pedro Ruiz',36,'Jr Ica 741','956320247');



INSERT INTO PELUQUERO VALUES ('P017','Lucia Gomez',27,'Av Puno 852','956320248');



INSERT INTO PELUQUERO VALUES ('P018','Diego Flores',33,'Calle Norte 963','956320249');



INSERT INTO PELUQUERO VALUES ('P019','Elena Vargas',30,'Av Central 159','956320250');

# Creacion tabla articulo


CREATE TABLE ARTICULO(

    Art_cod_pk char(5) not null primary key,

    Art_nom varchar(100) not null,

    Art_cant double not null

);
INSERT INTO ARTICULO values ('AR001', 'Tijera de corte', 10);
INSERT INTO ARTICULO values ('AR002', 'Navaja', 5);
INSERT INTO ARTICULO values ('AR003', 'Peines', 12);
INSERT INTO ARTICULO values ('AR004', 'Pinzas', 5);
INSERT INTO ARTICULO values ('AR005', 'Secadoras', 4);
INSERT INTO ARTICULO values ('AR006', 'Tintes', 20);
INSERT INTO ARTICULO values ('AR007', 'Rasuradora', 3);
INSERT INTO ARTICULO values ('AR008', 'Plancha alizadora', 3);
INSERT INTO ARTICULO values ('AR009', 'Shampoo', 7);
INSERT INTO ARTICULO values ('AR010', 'Calentador de cera', 3);
INSERT INTO ARTICULO values ('AR011', 'Papel aluminio', 15);


# Creacion tabla cliente

CREATE TABLE CLIENTE (

   Cli_Cedula_pk char(4) not null primary key,

   Cli_nom varchar(100) not null,

   Cli_cat boolean not null,

   Cli_tel varchar (9)

   );
  insert into CLIENTE values ('C028','Alfonso Ramirez',0,'972882134');
   insert into CLIENTE values ('C029','Rafael Gonzales',1,'984526714');
   insert into CLIENTE values ('C030','Luis Garcia',0,'944235471');
   insert into CLIENTE values ('C031','Cesar Acuña',1,'900000000');
   insert into CLIENTE values ('C032','Rosario morales',1,'972512322');
   insert into CLIENTE values ('C033','Pedro Bravo',0,'970882104');
   insert into CLIENTE values ('C034','Stand Manzan',1,'965431340');
  insert into CLIENTE values ('C035','Azucena Cotito',0 ,'965021314');
 insert into CLIENTE values ('C036','Araceli Rodriguez',0,'976251041');
insert into CLIENTE values ('C044','Mari Vargas',1,'972289272');


# Creacion tabla servicio



create table SERVICIO (

   Servicio_pk integer not null primary key,

   Serv_nombre varchar (100) not null ,

   Serv_precio double not null

   );

insert into SERVICIO VALUES ( 1,'CORTE', 20);

insert into SERVICIO values (002,'LACEADO DE CABELLO', 70);

insert into SERVICIO values (003,'DECOLORACION', 50);

insert into SERVICIO values (004,'LIMPIEZA FACIAL', 30);

insert into SERVICIO values (005,'DEPILACION DE CEJAS', 35);

insert into SERVICIO values (006,'COBERTURA DE CANAS', 70);

insert into SERVICIO values (007,'ONDULACION', 120);

insert into SERVICIO values (008,'TRATAMIENTO DE RIZOS', 80);

insert into SERVICIO values (009,'MECHAS', 100);

insert into SERVICIO values (0010,'MANICURE', 50);

insert into SERVICIO values (0011,'PEDICURE', 50);

insert into SERVICIO values(0012,'LAVADO DE CABELLO',15);

insert into SERVICIO values(0013,'PEINADO BASICO',35);

insert into SERVICIO values(0014,'TINTURA DE CABELLO',50);

insert into SERVICIO values(0015,'TRATAMIENTO CAPILAR',80);

select *from SERVICIO;


# Creacion tabla Detalle_Peluquero_Articulo


CREATE TABLE Detalle_Peluquero_Articulo (
                Cedula_pk CHAR(4) NOT NULL,
                Art_cod_pk CHAR(5) NOT NULL,
                Det_Pel_Art_Fecha DATE NOT NULL,
                Det_Pel_Art_Hora TIME NOT NULL,
                Det_Pel_Art_Estado VARCHAR(100) DEFAULT 'BUEN ESTADO' NOT NULL,
                PRIMARY KEY (Cedula_pk, Art_cod_pk, Det_Pel_Art_Fecha, Det_Pel_Art_Hora)
);


# Creacion tabla Detalle_Peluquero_Cliente

CREATE TABLE Detalle_Peluquero_Cliente (
                Cedula_pk CHAR(4) NOT NULL,
                Cli_Cedula_pk CHAR(4) NOT NULL,
                Det_Pel_Cli_fecha DATE NOT NULL,
                Det_Pel_Cli_hora TIME NOT NULL,
                Servicio_pk INT NOT NULL,
                PRIMARY KEY (Cedula_pk, Cli_Cedula_pk, Det_Pel_Cli_fecha, Det_Pel_Cli_hora)
);


#RELACIONES ENTRE TABLAS


ALTER TABLE Detalle_Peluquero_Cliente ADD CONSTRAINT servicio_detalle_peluquero_cliente_fk
FOREIGN KEY (Servicio_pk)
REFERENCES Servicio (Servicio_pk)
ON DELETE NO ACTION
ON UPDATE NO ACTION;

ALTER TABLE Detalle_Peluquero_Articulo ADD CONSTRAINT articulo_detalle_peluquero_articulo_fk
FOREIGN KEY (Art_cod_pk)
REFERENCES Articulo (Art_cod_pk)
ON DELETE NO ACTION
ON UPDATE NO ACTION;

ALTER TABLE Detalle_Peluquero_Cliente ADD CONSTRAINT cliente_detalle_peluquero_cliente_fk
FOREIGN KEY (Cli_Cedula_pk)
REFERENCES Cliente (Cli_Cedula_pk)
ON DELETE NO ACTION
ON UPDATE NO ACTION;

ALTER TABLE Detalle_Peluquero_Cliente ADD CONSTRAINT peluquero_detalle_peluquero_cliente_fk
FOREIGN KEY (Cedula_pk)
REFERENCES Peluquero (Cedula_pk)
ON DELETE NO ACTION
ON UPDATE NO ACTION;

ALTER TABLE Detalle_Peluquero_Articulo ADD CONSTRAINT peluquero_detalle_peluquero_articulo_fk
FOREIGN KEY (Cedula_pk)
REFERENCES Peluquero (Cedula_pk)
ON DELETE NO ACTION
ON UPDATE NO ACTION;


#RECIEN INGRESAMOS REGISTROS EN DETALLES



#CREACION TABLA VENTA Y DETALLE_VENTA

CREATE TABLE VENTA (
    Ven_id_pk INT AUTO_INCREMENT PRIMARY KEY,
    Cli_Cedula_fk CHAR(4) NOT NULL,
    Ven_fecha DATETIME NOT NULL,
    Ven_total DOUBLE NOT NULL,    
    FOREIGN KEY (Cli_Cedula_fk) REFERENCES CLIENTE(Cli_Cedula_pk)
);


CREATE TABLE DETALLE_VENTA (
    Det_id_pk INT AUTO_INCREMENT PRIMARY KEY,
    Ven_id_fk INT NOT NULL,
    Art_cod_fk CHAR(5) NOT NULL,  
    Det_cantidad INT NOT NULL,
    Det_precio_unitario DOUBLE NOT NULL,
    FOREIGN KEY (Ven_id_fk) REFERENCES VENTA(Ven_id_pk) ON DELETE CASCADE,
    FOREIGN KEY (Art_cod_fk) REFERENCES ARTICULO(Art_cod_pk)
);

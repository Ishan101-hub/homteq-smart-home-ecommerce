DROP TABLE IF EXIST Product;

CREATE TABLE Product(
    prodId int auto_increment,
    prodName varchar(200) not null,
    prodPicNameSmall varchar(200) not null,
    prodPicNameLarge varchar(200) not null,
    prodDescripShort varchar(1000),
    prodDescripLong varchar(3000),
    prodPrice decimal(8,2) not null default '0.00',
    prodQuatity int not null default '100',
    constraint p_pid_pk primary key(prodId)

);

INSERT INTO product(prodName, prodPicNameSmall, prodPicNameLarge, prodDescripShort, prodDescripLong, prodPrice, prodQuatity)
VALUES
('HIVE Active Heating Thermostat', 'hivesmall.jpg', 'hivebig.jpg', 
'Hive Active Heating connects you and your heating system via an app on your mobile device to give you convenient  
control over operating times from wherever you are.',  
'With an all-new wall-mounted thermostat control unit, Hive Active Heating looks great and can reduce the heating  
bills in any home. With control from your mobile, laptop or tablet, you\'ll never need to heat an empty home again. 
Up to six heating events can be scheduled throughout the day, so you can wake up in comfort, cut the heating while 
the house is empty and return to a comfortable home after a long day at work. ',  
145.00, 35);


drop table if exists Users;

create table Users (
    userId            INT             AUTO_INCREMENT, 
    userType          VARCHAR(20)     NOT NULL, 
    userFName         VARCHAR(100)    NOT NULL, 
    userSName         VARCHAR(100)    NOT NULL, 
    userAddress       VARCHAR(200)    NOT NULL, 
    userPostCode      VARCHAR(20)     NOT NULL, 
    userTelNo         VARCHAR(20)     NOT NULL, 
    userEmail         VARCHAR(100)    NOT NULL UNIQUE, 
    userPassword      VARCHAR(100)    NOT NULL, 
    CONSTRAINT        u_uid_pk        PRIMARY KEY (userId) 
)

INSERT INTO 
Users  
(userType, userFName, userSName, userAddress, userPostCode, userTelNo, userEmail, userPassword) 
VALUES 
('Admin', 'Luke', 'Skywalker', '23 Tatooine Road, Brighton', 'BN1 2CD', '02079115001', 'ls@jedi.com', '?skyw@lk!'), 
('Customer', 'Darth', 'Vader', '23 Death Star Road, Bath', 'BA4 1KD', '02079115002', 'dv@sith.com', 'vad3r!D@rth'), 
('Customer', 'Leia', 'Organa', '23 Alderaan Street, London', 'NW4 6RF', '02079115003', 'lo@princess.com', '?l3i@!');
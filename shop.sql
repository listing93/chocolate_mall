drop database if exists shop;
create database shop default character set utf8 collate utf8_general_ci;
grant all on shop.* to 'staff'@'localhost' identified by 'password';
use shop;

create table category (
    id int auto_increment primary key,
    cname varchar(100) not null
);

create table supplier (
    id int auto_increment primary key,
    sname varchar(100) not null,
    phone varchar(20),
    address varchar(200),
    email varchar(100)
);

CREATE TABLE employee (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    salary INT NOT NULL,
    phone VARCHAR(20),
    national_id VARCHAR(20) UNIQUE,
    birth DATE,
    start_date DATE,
    address VARCHAR(200),
    email VARCHAR(100) UNIQUE,
    position VARCHAR(50),
    super_id INT,
    FOREIGN KEY (super_id) REFERENCES employee(id)
);

create table product (
    id int auto_increment primary key,
    name varchar(200) not null,
    price int not null,
    cost int not null,
    amount int not null,
	sold INT DEFAULT 0,
    category_id int,
    supplier_id int,
	add_employee INT,
	image VARCHAR(255),
    foreign key (category_id) references category(id),
    foreign key (supplier_id) references supplier(id),
	FOREIGN KEY (add_employee) REFERENCES employee(id)
);

create table customer (
	id int auto_increment primary key, 
	name varchar(100) not null, 
	address varchar(200) not null, 
	login varchar(100) not null unique, 
	password varchar(100) not null,
	email VARCHAR(100) NOT NULL UNIQUE,
	phone VARCHAR(20)   
);

create table purchase (
	id int not null primary key, 
	customer_id int not null, 
	foreign key(customer_id) references customer(id)
);

create table purchase_detail (
	purchase_id int not null, 
	product_id int not null, 
	count int not null, 
	primary key(purchase_id, product_id), 
	foreign key(purchase_id) references purchase(id), 
	foreign key(product_id) references product(id)
);

create table favorite (
	customer_id int not null, 
	product_id int not null, 
	primary key(customer_id, product_id), 
	foreign key(customer_id) references customer(id), 
	foreign key(product_id) references product(id)
);

INSERT INTO category (cname) VALUES
('黑巧克力'),
('牛奶巧克力'),
('白巧克力'),
('榛果巧克力'),
('巧克力禮盒'),
('可可粉'),
('薄片巧克力'),
('巧克力棒'),
('巧克力餅乾'),
('節慶限定巧克力');

INSERT INTO supplier (sname, phone, address, email) VALUES
('甜蜜工坊有限公司', '02-8787-1234', '台北市信義區松山路101號', 'sweetshop@choco.com'),
('可可王國企業社', '03-5566-7788', '新竹縣竹北市可可街88號', 'coco.kingdom@mail.com'),
('黑金巧克力股份有限公司', '04-2233-8899', '台中市南區黑巧大道66號', 'info@darkchoco.com'),
('幸福可可有限公司', '06-3344-5566', '台南市東區幸福路10號', 'hello@happycocoa.com'),
('皇家可可國際貿易', '07-7777-9999', '高雄市苓雅區貿易一路1號', 'royalcocoa@trading.com'),
('巧克夢工場股份有限公司', '02-2345-6789', '台北市大安區夢想街1號', 'dream@chocomagic.com'),
('頂級可可行', '03-3210-4321', '桃園市中壢區文化路22號', 'premium@coco.com'),
('南方巧克力有限公司', '05-8888-1234', '嘉義市東區文化南路3號', 'south@chocolove.com'),
('巧心實業社', '06-1111-2222', '台南市北區誠品街9號', 'service@chocosoul.com'),
('永可可貿易有限公司', '07-9999-0000', '高雄市前鎮區成功路88號', 'info@forevercocoa.com');

INSERT INTO employee (name, salary, phone, national_id, birth, start_date, address, email, position, super_id) VALUES
('王大明', 60000, '0911-111-111', 'A123456789', '1985-04-10', '2020-01-15', '台北市信義區一段1號', 'dm.wang@choco.com', '經理', NULL),
('李小美', 50000, '0922-222-222', 'B223456789', '1990-08-22', '2021-03-10', '新北市板橋區二段2號', 'xm.li@choco.com', '副理', 1),
('張偉哲', 45000, '0933-333-333', 'C323456789', '1992-11-05', '2021-06-01', '桃園市中壢區三段3號', 'wz.zhang@choco.com', '倉管', 2),
('陳怡君', 42000, '0944-444-444', 'D423456789', '1988-12-12', '2022-02-28', '台中市西屯區四段4號', 'yj.chen@choco.com', '行銷', 2),
('林俊宏', 48000, '0955-555-555', 'E523456789', '1991-06-18', '2020-09-09', '高雄市三民區五段5號', 'jh.lin@choco.com', '財務', 1),
('吳佩珊', 40000, '0966-666-666', 'F623456789', '1993-07-25', '2023-01-01', '新竹市東區六段6號', 'ps.wu@choco.com', '客服', 2),
('蔡宗霖', 38000, '0977-777-777', 'G723456789', '1994-09-30', '2023-03-15', '台南市南區七段7號', 'zl.cai@choco.com', '倉管', 3),
('周思妤', 39000, '0988-888-888', 'H823456789', '1995-02-02', '2023-04-01', '台中市北屯區八段8號', 'sy.zhou@choco.com', '客服', 4),
('楊立軒', 37000, '0999-999-999', 'I923456789', '1990-10-10', '2023-05-01', '新北市新莊區九段9號', 'lx.yang@choco.com', '業務', 2),
('曾靜怡', 42000, '0900-000-000', 'J123456789', '1989-03-03', '2021-11-11', '花蓮市美崙路10號', 'jy.zeng@choco.com', '行銷', 2),
('謝宏義', 46000, '0910-123-456', 'K123456789', '1992-05-12', '2022-06-20', '台南市中西區11號', 'hy.hsieh@choco.com', '開發', 1),
('許如萍', 38000, '0921-234-567', 'L123456789', '1991-01-25', '2023-07-15', '高雄市鼓山區12號', 'rp.hsu@choco.com', '倉管', 3),
('馮冠文', 39000, '0932-345-678', 'M123456789', '1993-09-15', '2022-10-01', '嘉義市西區13號', 'gw.feng@choco.com', '品管', 2),
('廖子涵', 37000, '0943-456-789', 'N123456789', '1990-07-07', '2023-02-01', '台北市大安區14號', 'zh.liao@choco.com', '業務', 9),
('陳柏宇', 42000, '0954-567-890', 'O123456789', '1994-12-18', '2021-08-08', '屏東市和平路15號', 'by.chen@choco.com', '設計', 4);

INSERT INTO product (name, price, cost, amount, sold, category_id, supplier_id,add_employee, image) VALUES
('極濃黑巧克力磚 85%', 150, 80, 100, 0, 1, 3, 1, 'image/1.jpg'),
('香滑牛奶巧克力球', 90, 45, 150, 0, 2, 1, 1, 'image/2.jpg'),
('頂級白巧克力片', 100, 50, 120, 0, 3, 2, 1, 'image/3.jpg'),
('榛果融心巧克力', 160, 90, 80, 0, 4, 4, 1, 'image/4.jpg'),
('情人節限定巧克力禮盒', 399, 220, 40, 0, 5, 5, 1, 'image/5.jpg'),
('純可可粉 500g', 130, 60, 95, 0, 6, 6, 1, 'image/6.jpg'),
('薄片黑巧克力', 120, 55, 90, 0, 7, 7, 1, 'image/7.jpg'),
('巧克力脆棒 6入裝', 110, 50, 130, 0, 8, 8, 1, 'image/8.jpg'),
('可可餅乾夾心組', 140, 70, 70, 0, 9, 9, 1, 'image/9.jpg'),
('聖誕限定巧克力禮盒', 450, 250, 30, 0, 10, 10, 1, 'image/10.jpg'),
('原味黑巧克力豆', 80, 40, 110, 0, 1, 2, 4, 'image/11.jpg'),
('香草牛奶巧克力片', 95, 48, 140, 0, 2, 3, 4, 'image/12.jpg'),
('絲滑白巧克脆片', 105, 52, 115, 0, 3, 4, 4, 'image/13.jpg'),
('榛果黑巧棒棒糖', 85, 42, 200, 0, 4, 5, 4, 'image/14.jpg'),
('手工巧克力禮袋', 300, 160, 35, 0, 5, 6, 10, 'image/15.jpg'),
('特濃可可粉 1kg', 240, 130, 60, 0, 6, 7, 10, 'image/16.jpg'),
('冷藏薄片巧克力', 135, 68, 85, 0, 7, 8, 10, 'image/17.jpg'),
('迷你巧克力棒禮盒', 160, 90, 70, 0, 8, 9, 10, 'image/18.jpg'),
('雙層夾心巧克餅', 145, 78, 60, 0, 9, 10, 10, 'image/19.jpg'),
('萬聖節限定南瓜巧克力', 320, 190, 45, 0, 10, 1, 10, 'image/20.jpg'),
('低糖黑巧克力磚', 140, 75, 105, 0, 1, 4, 9, 'image/21.jpg'),
('焦糖牛奶巧克力片', 100, 52, 125, 0, 2, 5, 10, 'image/22.jpg'),
('開心果白巧克力', 155, 82, 65, 0, 3, 6, 3, 'image/23.jpg'),
('榛果爆漿巧克力', 170, 95, 75, 0, 4, 7, 3, 'image/24.jpg'),
('聖誕限定紅金禮盒', 420, 240, 25, 0, 5, 8, 3, 'image/25.jpg'),
('濃純可可粉罐裝', 150, 70, 90, 0, 6, 9, 7, 'image/26.jpg'),
('涼感薄荷黑巧', 130, 60, 95, 0, 7, 10, 7, 'image/27.jpg'),
('大包裝巧克力棒', 180, 95, 55, 0, 8, 1, 7, 'image/28.jpg'),
('起司口味巧克力餅', 135, 70, 80, 0, 9, 2, 7, 'image/29.jpg'),
('新年限定金巧禮盒', 500, 280, 20, 0, 10, 3, 7, 'image/30.jpg');

INSERT INTO customer (name, address, login, password, email, phone) VALUES
('林小芳', '台北市大安區信義路100號', 'linxf01', 'pass1234', 'linxf01@mail.com', '0912-345-678'),
('陳志明', '新北市板橋區中山路200號', 'chenzm02', 'mypassword', 'chenzm02@mail.com', '0922-456-789'),
('黃怡君', '桃園市中壢區復興路58號', 'huangyj03', 'ilovechoco', 'huangyj03@mail.com', '0933-567-890'),
('李大仁', '台中市西區公益路300號', 'lidr04', 'abc12345', 'lidr04@mail.com', '0944-678-901'),
('王小明', '高雄市前鎮區中華五路188號', 'wangxm05', 'pw987654', 'wangxm05@mail.com', '0955-789-012'),
('曾佩珊', '新竹市東區科技路88號', 'zengps06', 'secure001', 'zengps06@mail.com', '0966-890-123'),
('張育誠', '台南市中西區健康路22號', 'zhangyc07', 'qwerty78', 'zhangyc07@mail.com', '0977-901-234'),
('周雅慧', '基隆市仁愛區海岸路10號', 'zhouyh08', 'mypw2023', 'zhouyh08@mail.com', '0988-012-345'),
('吳宗憲', '嘉義市文化路77號', 'wuzx09', 'haha2020', 'wuzx09@mail.com', '0999-123-456'),
('許小潔', '花蓮市中山路66號', 'xuxj10', 'choco88', 'xuxj10@mail.com', '0900-234-567');

<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class Tiketin extends Migration {
 public function up(){
 $sql = [
 'CREATE TABLE roles (id INT PRIMARY KEY AUTO_INCREMENT, role_name VARCHAR(30) NOT NULL UNIQUE, description VARCHAR(255))',
 'CREATE TABLE users (id INT PRIMARY KEY AUTO_INCREMENT, role_id INT NOT NULL, name VARCHAR(120) NOT NULL, email VARCHAR(190) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, phone VARCHAR(30), status VARCHAR(20) DEFAULT "active", FOREIGN KEY(role_id) REFERENCES roles(id))',
 'CREATE TABLE event_categories (id INT PRIMARY KEY AUTO_INCREMENT, category_name VARCHAR(80) NOT NULL UNIQUE, description TEXT)',
 'CREATE TABLE events (id INT PRIMARY KEY AUTO_INCREMENT, organizer_id INT NOT NULL, category_id INT NOT NULL, event_name VARCHAR(150) NOT NULL, slug VARCHAR(190) NOT NULL UNIQUE, description TEXT, poster VARCHAR(255), event_date DATE NOT NULL, start_time TIME, end_time TIME, venue VARCHAR(150), address TEXT, status VARCHAR(20) DEFAULT "draft", FOREIGN KEY(organizer_id) REFERENCES users(id), FOREIGN KEY(category_id) REFERENCES event_categories(id))',
 'CREATE TABLE ticket_categories (id INT PRIMARY KEY AUTO_INCREMENT, event_id INT NOT NULL, ticket_name VARCHAR(80) NOT NULL, price INT UNSIGNED NOT NULL, quota INT UNSIGNED NOT NULL, reserved_qty INT UNSIGNED DEFAULT 0, sold_qty INT UNSIGNED DEFAULT 0, max_per_order INT UNSIGNED DEFAULT 5, sale_start DATETIME NOT NULL, sale_end DATETIME NOT NULL, status VARCHAR(20) DEFAULT "active", FOREIGN KEY(event_id) REFERENCES events(id))',
 'CREATE TABLE bookings (id INT PRIMARY KEY AUTO_INCREMENT, booking_code VARCHAR(40) UNIQUE NOT NULL, user_id INT NOT NULL, event_id INT NOT NULL, booking_date DATETIME NOT NULL, subtotal INT UNSIGNED NOT NULL, admin_fee INT UNSIGNED NOT NULL, discount INT UNSIGNED DEFAULT 0, total_amount INT UNSIGNED NOT NULL, status VARCHAR(20) DEFAULT "pending", expired_at DATETIME NOT NULL, FOREIGN KEY(user_id) REFERENCES users(id), FOREIGN KEY(event_id) REFERENCES events(id), INDEX(status,expired_at))',
 'CREATE TABLE booking_items (id INT PRIMARY KEY AUTO_INCREMENT, booking_id INT NOT NULL, ticket_category_id INT NOT NULL, quantity INT UNSIGNED NOT NULL, unit_price INT UNSIGNED NOT NULL, subtotal INT UNSIGNED NOT NULL, FOREIGN KEY(booking_id) REFERENCES bookings(id), FOREIGN KEY(ticket_category_id) REFERENCES ticket_categories(id))',
 'CREATE TABLE payments (id INT PRIMARY KEY AUTO_INCREMENT, booking_id INT NOT NULL, payment_reference VARCHAR(80) UNIQUE NOT NULL, payment_method VARCHAR(40), amount INT UNSIGNED NOT NULL, payment_status VARCHAR(20) DEFAULT "pending", paid_at DATETIME, created_at DATETIME NOT NULL, FOREIGN KEY(booking_id) REFERENCES bookings(id))',
 'CREATE TABLE e_tickets (id INT PRIMARY KEY AUTO_INCREMENT, booking_item_id INT NOT NULL, ticket_code VARCHAR(40) UNIQUE NOT NULL, attendee_name VARCHAR(120) NOT NULL, attendee_email VARCHAR(190) NOT NULL, qr_token VARCHAR(80) UNIQUE NOT NULL, status VARCHAR(20) DEFAULT "valid", issued_at DATETIME NOT NULL, FOREIGN KEY(booking_item_id) REFERENCES booking_items(id))',
 'CREATE TABLE check_ins (id INT PRIMARY KEY AUTO_INCREMENT, e_ticket_id INT NOT NULL UNIQUE, officer_id INT NOT NULL, checkin_time DATETIME NOT NULL, status VARCHAR(20), FOREIGN KEY(e_ticket_id) REFERENCES e_tickets(id), FOREIGN KEY(officer_id) REFERENCES users(id))',
 'CREATE TABLE payment_logs (id INT PRIMARY KEY AUTO_INCREMENT, payment_id INT NOT NULL, gateway_event_id VARCHAR(100) UNIQUE, payload TEXT, signature_valid BOOLEAN, processed_at DATETIME, FOREIGN KEY(payment_id) REFERENCES payments(id))',
 'CREATE TABLE activity_logs (id INT PRIMARY KEY AUTO_INCREMENT, user_id INT NOT NULL, activity VARCHAR(100), description TEXT, ip_address VARCHAR(45), created_at DATETIME, FOREIGN KEY(user_id) REFERENCES users(id))',
 'CREATE TABLE event_officers (id INT PRIMARY KEY AUTO_INCREMENT, event_id INT NOT NULL, officer_id INT NOT NULL, assigned_at DATETIME, UNIQUE(event_id,officer_id), FOREIGN KEY(event_id) REFERENCES events(id), FOREIGN KEY(officer_id) REFERENCES users(id))'];
 foreach($sql as $s) $this->db->query($s.' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
 }
 public function down(){foreach(array_reverse(['roles','users','event_categories','events','ticket_categories','bookings','booking_items','payments','e_tickets','check_ins','payment_logs','activity_logs','event_officers']) as $t) $this->forge->dropTable($t,true);}
}

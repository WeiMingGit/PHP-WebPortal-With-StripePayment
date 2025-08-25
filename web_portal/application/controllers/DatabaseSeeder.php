<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DatabaseSeeder extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function run() {

        $sql_users = "CREATE TABLE IF NOT EXISTS users (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            display_name VARCHAR(100) NOT NULL,
            email VARCHAR(255) NULL,
            role VARCHAR(50) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";;
        $this->db->query($sql_users);

        $this->db->insert('users', [
            'username' => 'admin',
            'password' => password_hash('password123', PASSWORD_BCRYPT),
            'display_name' => 'Administrator',
            'email' => 'ongweiming96@gmail.com',
            'role' => 'admin'
        ]);

        $sql_products = "CREATE TABLE IF NOT EXISTS products (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            code VARCHAR(100) NOT NULL UNIQUE,
            name VARCHAR(100) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            description VARCHAR(255) NULL,
            uom VARCHAR(50) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->db->query($sql_products);

        $sql_purchase_orders = "CREATE TABLE IF NOT EXISTS purchase_orders (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            code VARCHAR(100) NOT NULL UNIQUE,
            user_id INT(11) NOT NULL,
            address VARCHAR(255) NOT NULL,
            remarks VARCHAR(255) NULL,
            grand_total DECIMAL(10,2) NOT NULL,
            stripe_payment_intent_id VARCHAR(255) NULL,
            payment_status VARCHAR(50) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->db->query($sql_purchase_orders);

        $sql_purchase_order_details = "CREATE TABLE IF NOT EXISTS purchase_order_details (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            purchase_order_id INT(11) NOT NULL,
            product_code VARCHAR(100) NOT NULL,
            product_name VARCHAR(100) NOT NULL,
            description VARCHAR(255) NULL,
            qty DECIMAL(10,2) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            sub_total DECIMAL(10,2) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (purchase_order_id) REFERENCES purchase_orders(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->db->query($sql_purchase_order_details);


        $sql_sessions = "CREATE TABLE IF NOT EXISTS ci_sessions (
            id VARCHAR(128) NOT NULL,
            ip_address VARCHAR(45) NOT NULL,
            timestamp INT(10) unsigned DEFAULT 0 NOT NULL,
            data TEXT,
            PRIMARY KEY (id),
            KEY ci_sessions_timestamp (timestamp)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->db->query($sql_sessions);

        echo "Database seeded successfully!";
    }
}

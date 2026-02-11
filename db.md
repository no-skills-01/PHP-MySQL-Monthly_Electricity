```bash
docker exec -it mysql mysql -u root -p
```

password; root

```sql
USE mydb;

CREATE TABLE monthly_bills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    month VARCHAR(20) NOT NULL,
    units INT NOT NULL,
    bill_amount DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
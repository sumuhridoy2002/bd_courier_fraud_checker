# BD Courier Fraud Checker

A Laravel project to check courier fraud in Bangladesh.

## 1. Clone the repository
```bash
git clone https://github.com/sumuhridoy2002/bd_courier_fraud_checker.git
```

## 2. Change into the project directory
```bash
cd bd_courier_fraud_checker
```

## 3. Install PHP dependencies (using Composer)
```bash
composer install
```

## 4. Copy the example environment file to create your .env file and set courier credentials (Pathao, Redx & SteadFast)
```bash
cp .env.example .env
```

## 5. Generate a unique application key
```bash
php artisan key:generate
```

## 6. Run database migrations to create the necessary tables
```bash
php artisan migrate
```

## 7. Start the local development server
```bash
php artisan serve
```

Happy Coding 🚀
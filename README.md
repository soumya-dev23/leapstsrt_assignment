Tech Stack:Laravel,MySQL, PHP 8+

Features:

Fetch 5 random users per request

Store data in normalized tables

Filter users by gender, city, country

Limit number of records

Select specific response fields

Database Tables

users → name, email

user_details → gender

user_locations → city, country

Relationships:

User hasOne UserDetail

User hasOne UserLocation  ### The API (randomuser.me) returns only one location per user. That's why One to One relationships ############

Setup: 

git clone <repo-url>
cd project-folder
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve

Fetch Random Users (Web Route)
GET /fetch-random-users


Makes 5 API calls to randomuser.me

Saves users to database

Prevents duplicates using email

also scheduler is implemented 


Public API: 

Get All Users (Default Limit 10)

http://localhost:8000/api/users


Combine Filters with Limits (Gender + Country)


http://localhost:8000/api/users?gender=male&country=India&limit=5

Select Specific Fields Only With Filters + Limit (Advanced)

http://localhost:8000/api/users?gender=female&country=India&fields=name,city&limit=5



sql file available 
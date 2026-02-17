ICore: The Elite Laravel API Foundation
ICore is a world-class, production-ready Laravel 12 starter kit designed for developers who demand high-performance architecture without the repetitive boilerplate. Built on the Repository-Service-Resource pattern, it provides a standardized engine for global-scale applications.

🚀 Key Features
Layered Architecture: Strict separation of concerns using Service and Repository layers.

Intelligent Analytics: Built-in StatsHelper for period-over-period growth and trend tracking.

Secure File Handling: Standardized UUID-based file uploads to prevent IDOR and collisions.

Global Exception Handling: Automated JSON responses for all API errors and 404s.

Advanced Querying: Integrated with Spatie Query Builder for instant filtering, sorting, and searching.

Developer Velocity: Pre-configured with Pest, Pint, and Sail for a modern DX.

🛠 Installation
You can create a new project using ICore via Composer:

Bash
composer create-project icon/icore your-app-name
The installation script will automatically:

Set up your .env file.

Generate your App Key.

Create a local SQLite database (default).

Run your migrations.

Link your storage folder for file uploads.

🏗 The Architecture
1. The Repository Layer
Handles all database logic. Use it to keep your models clean and your queries reusable.

PHP
// app/Repositories/V1/BaseRepository.php
// Provides countBetween(), getTrend(), and advanced filtering out of the box.
2. The Service Layer
The "brain" of your application. Handles business logic and coordinates between repositories and helpers.

PHP
// app/Services/V1/BaseService.php
// Provides secure UUID file uploads and data orchestration.
3. The Analytics Engine
Fetch growth data and chart-ready trends with zero effort.

PHP
// Example: Monthly growth vs previous month
$stats = StatsHelper::getComparisonPeriods('month');
$growth = StatsHelper::calculateGrowth($current, $previous);
📂 File Handling
ICore renames all uploads to UUIDs by default, keeping your storage clean and secure.

PHP
// Inside any Service
$path = $this->uploadFile($request->file('avatar'), 'profiles');
// Returns: https://domain.com/storage/profiles/f47ac10b-58cc...png
🚦 Standard API Responses
All responses follow a predictable structure, making frontend integration a breeze.

Success Response:

JSON
{
    "status": "success",
    "message": "Data retrieved",
    "data": { ... }
}
Error Response:

JSON
{
    "status": "error",
    "message": "Resource not found",
    "errors": null
}
🧪 Testing & Quality
Maintain high standards with built-in tools:

Bash
# Run tests via Pest
composer test

# Fix code styling via Pint
./vendor/bin/pint
📄 License
The ICore starter kit is open-sourced software licensed under the MIT license.
⚡ ICore: The Elite Laravel API Foundation
ICore is a world-class, production-ready Laravel 12 starter kit designed for developers who demand high-performance architecture without the repetitive boilerplate. Built on the Repository-Service-Resource pattern, it provides a standardized engine for global-scale applications.
________________________________________
🚀 Key Features
•	Layered Architecture: Strict separation of concerns using Service and Repository layers.
•	Intelligent Analytics: Built-in StatsHelper for period-over-period growth and trend tracking.
•	Secure File Handling: Standardized UUID-based file uploads to prevent IDOR and collisions.
•	Global Exception Handling: Automated JSON responses for all API errors and 404s.
•	Advanced Querying: Integrated with Spatie Query Builder for instant filtering, sorting, and searching.
•	Developer Velocity: Pre-configured with Pest, Pint, and Sail for a modern DX.
________________________________________
🛠 Installation
You can create a new project using ICore via Composer:
Bash
composer create-project icon/icore your-app-name
The installation script will automatically:
1.	Set up your .env file.
2.	Generate your App Key.
3.	Create a local SQLite database (default).
4.	Run your migrations.
5.	Link your storage folder for file uploads.
________________________________________
🏗 The Architecture
1. The Repository Layer
Handles all database logic. Use it to keep your models clean and your queries reusable.
•	Location: app/Repositories/V1/BaseRepository.php
•	Features: Provides countBetween(), getTrend(), and advanced filtering out of the box.
2. The Service Layer
The "brain" of your application. Handles business logic and coordinates between repositories and helpers.
•	Location: app/Services/V1/BaseService.php
•	Features: Provides secure UUID file uploads and data orchestration.
3. The Analytics Engine
Fetch growth data and chart-ready trends with zero effort.
PHP
// Example: Monthly growth vs previous month
$stats = StatsHelper::getComparisonPeriods('month');
$growth = StatsHelper::calculateGrowth($current, $previous);
________________________________________
📂 File Handling
ICore renames all uploads to UUIDs by default, keeping your storage clean and secure.
PHP
// Inside any Service
$path = $this->uploadFile($request->file('avatar'), 'profiles');
// Returns: https://domain.com/storage/profiles/f47ac10b-58cc...png
________________________________________
🚦 Standard API Responses
All responses follow a predictable structure, making frontend integration a breeze.
Status	Structure
Success	{ "status": "success", "message": "...", "data": {...} }
Error	{ "status": "error", "message": "...", "errors": null }
________________________________________
🧪 Testing & Quality
Maintain high standards with built-in tools:
Run tests via Pest:
Bash
composer test
Fix code styling via Pint:
Bash
./vendor/bin/pint
________________________________________
📄 License
The ICore starter kit is open-sourced software licensed under the MIT license.


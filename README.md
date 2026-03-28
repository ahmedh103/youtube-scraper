#  YouTube Course Scraper & AI Categorizer

A powerful Laravel-based application that automates the process of finding educational content on YouTube. It uses Google Gemini AI to brainstorm high-quality search queries and the YouTube Data API to fetch relevant playlists, saving them into a structured database for easy access.

---

##  Features

- **AI-Powered Discovery:** Uses Gemini 1.5 Flash to generate 15+ professional search titles for any given category.  
- **Automated Scraping:** Fetches YouTube Playlists automatically based on AI-generated queries.  
- **Background Processing:** Utilizes Laravel Queues to handle heavy API tasks without slowing down the user interface.  
- **Quota Management:** Built-in retry logic with exponential backoff to handle "429 Too Many Requests" errors from free-tier APIs.  
- **Modern RTL Interface:** A clean, Bootstrap 5 responsive UI designed for Arabic/English support.  
- **Smart Filtering:** Browse courses by category with real-time statistics.  

---

##  Prerequisites

Before you begin, ensure you have the following installed:

- PHP: ^8.1  
- Composer (PHP Package Manager)  
- MySQL or any supported SQL database  

### API Keys:

- Google Gemini API Key: Obtain from Google AI Studio  
- YouTube Data API v3 Key: Obtain from Google Cloud Console  

---

##  Installation Steps

### 1. Clone the Repository

```bash
git clone https://github.com/your-username/youtube-scraper.git
cd youtube-scraper
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Setup

```bash
cp .env.example .env
```

Update your `.env` file:

```env
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# API Configuration
GEMINI_API_KEY=your_gemini_key_here
YOUTUBE_API_KEY=your_youtube_key_here

# Queue Strategy
QUEUE_CONNECTION=database
```

### 4. Database Migration

```bash
php artisan migrate
```

---

##  Execution Guide

To run the project successfully, you need to have three separate processes running:

### Start the Web Server

```bash
php artisan serve
```

### Start the Background Worker (CRITICAL)

```bash
php artisan queue:work
```



---

##  Core Logic & File Structure

- `app/Services/AIService.php` → Handles communication with Gemini  
- `app/Services/YouTubeService.php` → Communicates with YouTube API  
- `app/Jobs/ScrapeCoursesJob.php` → Main workflow logic  
- `resources/views/index.blade.php` → Dashboard UI  
- `public/css/app.css` → Custom styles  

---

##  How It Works (The Logic)

1. **Input:** User enters categories (e.g., Marketing, Coding)  
2. **AI Brainstorming:** Gemini generates search queries  
3. **Data Retrieval:** YouTube API fetches playlists  
4. **Data Storage:** Saves unique playlists into database  
5. **UI Update:** Page reloads to display results  







# Rock Paper Scissors Game

A full-stack web-based Rock Paper Scissors game with AI hand gesture recognition and real-time multiplayer functionality.

## Features

### 🎮 Game Modes

- **Single Player**: Play against AI using hand gesture recognition via webcam
- **Multiplayer**: Real-time online matches between two players
- **Matchmaking**: Automatic pairing system for online games

### 🤖 AI & Technology

- **Hand Gesture Recognition**: Uses TensorFlow.js and Handpose model
- **Real-time Detection**: Webcam-based gesture detection for rock, paper, scissors
- **Smart Matchmaking**: Join existing games or create new lobbies

### 👤 User Features

- **User Authentication**: Secure registration and login system
- **Profile Management**: Customizable profiles with picture uploads
- **Game History**: Track both single-player and multiplayer match records
- **Leaderboard**: Competitive ranking system
- **Dashboard**: Centralized hub for all game features

### 🎨 User Experience

- **Responsive Design**: Works on desktop and mobile devices
- **Sound Effects**: Immersive audio feedback
- **Animations**: Smooth transitions and visual effects
- **Modern UI**: Custom-styled interface with gradient themes

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
- **Backend**: PHP 7.4+, MySQL
- **AI/ML**: TensorFlow.js, Handpose Model
- **Database**: MySQL with relational design
- **Audio**: HTML5 Audio API

## Installation

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- Modern web browser with webcam support

### Setup Instructions

1. **Clone the repository**

   ```bash
   git clone https://github.com/yourusername/rock-paper-scissors-game.git
   cd rock-paper-scissors-game
   ```

2. **Database Setup**

   - Import `rock_paper_scissors.sql` into your MySQL database
   - Update database credentials in `db_connect.php`

3. **Configure Web Server**

   - Place files in your web server directory (e.g., `htdocs`, `www`)
   - Ensure PHP and MySQL are properly configured

4. **Permissions**

   - Set write permissions for the `uploads/` directory

   ```bash
   chmod 755 uploads/
   ```

5. **Access the Application**
   - Open your browser and navigate to your local server
   - Register a new account or login to start playing

## Database Schema

The application uses four main tables:

- `users`: User accounts and profiles
- `game_history`: Single-player game records
- `multiplayer_games`: Online multiplayer matches
- `games`: General game state management

## File Structure

├── images/ # Game assets (rock, paper, scissors icons)
├── sounds/ # Audio files
├── uploads/ # User profile pictures
├── game.php # Multiplayer game interface
├── game_with_computer.php # Single-player with AI
├── dashboard.php # Main user dashboard
├── login.php # User authentication
├── register.php # User registration
├── profile.php # User profile management
├── history.php # Game history viewer
├── leaderboard.php # Player rankings
├── db_connect.php # Database configuration
└── rock_paper_scissors.sql # Database schema

## How to Play

### Single Player Mode

1. Allow camera permissions when prompted
2. Make rock ✊, paper ✋, or scissors ✌️ gestures in front of your webcam
3. The AI will detect your gesture and play against you
4. Results are automatically saved to your game history

### Multiplayer Mode

1. Click "Play Online" from the dashboard
2. Either join an existing game or create a new one
3. Wait for another player to join
4. Make your choice when both players are ready
5. Results update in real-time

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Acknowledgments

- TensorFlow.js team for the machine learning capabilities
- Bootstrap for the responsive design framework
- The open-source community for inspiration and resources

// Sound files
const sounds = {
    backgroundMusic: new Audio('/rockpaperscissor/sounds/stumble_guys.mp3'),
};

// Configure background music
sounds.backgroundMusic.loop = true;
sounds.backgroundMusic.volume = 0.3; // Adjust volume

// Start background music immediately
function startBackgroundMusic() {
    sounds.backgroundMusic
        .play()
        .then(() => console.log('Background music started'))
        .catch((error) => console.error('Error playing background music:', error));
}

// Stop background music
function stopBackgroundMusic() {
    sounds.backgroundMusic.pause();
    sounds.backgroundMusic.currentTime = 0;
}

// Call startBackgroundMusic directly
startBackgroundMusic();

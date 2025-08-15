// script.js
document.addEventListener('DOMContentLoaded', () => {
    async function playGame(choice) {
        const response = await fetch('process_game.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ choice })
        });
        const result = await response.json();
        document.getElementById('result').innerText = result.message;
    }
    window.playGame = playGame;
});
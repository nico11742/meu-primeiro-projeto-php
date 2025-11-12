document.addEventListener('DOMContentLoaded', () => {
    const botao = document.getElementById('meuBotao');

    if (botao) {
        botao.addEventListener('click', () => {
            alert('Ação JavaScript executada!');
            console.log('Botão clicado.');
        });
    }
});
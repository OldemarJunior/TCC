<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frota Brasil</title>
</head>
<body>
    <center>
        <h1>Frota Brasil S.A.</h1>

        <!-- Formulário de login -->
        <form id="loginForm" method="post">
            <div>
                <label for="username">Usuário (email):</label><br>
                <input type="text" id="username" name="username" required placeholder="Digite seu e-mail">
            </div>
            <br>
            <div>
                <label for="password">Senha:</label><br>
                <input type="password" id="password" name="password" required placeholder="Digite sua senha">
            </div>
            <br>
            <div>
                <button type="submit">Entrar</button>
            </div>
        </form>

        <p id="message" style="color:red;"></p>
    </center>

    <script>
        const form = document.getElementById('loginForm');
        const message = document.getElementById('message');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;

            try {
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email: username, password: password })
                });

                const data = await response.json();

                if(response.ok){
                    message.style.color = 'green';
                    message.innerText = 'Login realizado com sucesso!';

                    localStorage.setItem('token', data.token);

                    // redireciona para o dashboard
                    window.location.href = '/interface-frotabrasil';
                } else {
                    message.style.color = 'red';
                    message.innerText = data.mensagem || 'Usuário ou senha inválidos!';
                }
            } catch(err) {
                message.style.color = 'red';
                message.innerText = 'Erro na conexão com o servidor.';
                console.error(err);
            }
        });
    </script>

   <footer style="border-top:4px solid #0080ff; padding:25px; text-align:center; background:#fafafa;">
        <p style="font-size:17px; color:#333; max-width:900px; margin:auto; line-height:1.6;">
            O Frota Brasil é um sistema que ajuda pequenas e médias empresas a gerenciar suas frotas com mais controle e eficiência. 
            Com ele, você acompanha manutenções, controla custos e obtém relatórios precisos sobre o desempenho dos veículos, garantindo 
            economia, organização e previsibilidade na gestão da sua frota.
        </p>
    </footer>
</body>
</html>



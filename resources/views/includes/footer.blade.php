    <footer>
        <div class="footer-section">
            <div class="footer-logo">MedPlantão</div>
            <p>Conectando médicos e contratantes com eficiência e agilidade.</p>
        </div>

        <div class="footer-section">
            <h4>Links Úteis</h4>
            <ul>
                <li><a href="{{ route('home') }}">Início</a></li>
                <li><a href="{{ route('register') }}">Cadastrar</a></li>
                <li><a href="{{ route('login') }}">Entrar</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h4>Contato</h4>
            <ul>
                <li>Email: suporte@medplantao.com</li>
                <li>Telefone: (xx) 99999-9999</li>
            </ul>
        </div>

        <div class="footer-bottom">
            &copy; {{ date('Y') }} MedPlantão. Todos os direitos reservados.
        </div>
    </footer>

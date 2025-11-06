document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("registerForm");
    const fields = form.querySelectorAll("input[required], select[required]");
    const emailInput = form.querySelector("#email");

    const showError = (input, message) => {
        const errorElement = input.parentElement.querySelector(".error-message");
        const icon = input.parentElement.querySelector(".status-icon");

        input.classList.remove("valid");
        input.classList.add("invalid");
        icon.classList.remove("valid");
        icon.classList.add("invalid");
        // icon.textContent = "✖";

        errorElement.textContent = message;
        errorElement.classList.add("active");
    };

    const showSuccess = (input) => {
        const errorElement = input.parentElement.querySelector(".error-message");
        const icon = input.parentElement.querySelector(".status-icon");

        input.classList.remove("invalid");
        input.classList.add("valid");
        icon.classList.remove("invalid");
        icon.classList.add("valid");
        icon.textContent = "✔";

        errorElement.textContent = "";
        errorElement.classList.remove("active");
    };

    // Esta função lida com todos os campos, inclusive e-mail
    const validateField = async (input) => {
        if (!input.value.trim()) {
            showError(input, "Campo obrigatório.");
            return false;
        }

        if (input.type === "email") {
            const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!regex.test(input.value)) {
                showError(input, "Digite um e-mail válido.");
                return false;
            }

            // Checagem AJAX de e-mail duplicado
            try {
                // Ajuste para usar a rota correta /check_email ou /check-email, conforme o que seu backend está usando
                const response = await fetch(`/check_email?email=${encodeURIComponent(input.value)}`);
                if (!response.ok) {
                    // Se der erro de rede ou rota não encontrada, não interrompe o formulário, apenas loga
                    console.error("Erro na resposta fetch:", response.status);
                } else {
                    const data = await response.json();
                    if (data.exists) {
                        showError(input, "Este e-mail já está em uso.");
                        return false;
                    }
                }
            } catch (err) {
                console.error("Erro ao verificar e-mail:", err);
            }
        }

        if (input.name === "password" && input.value.length < 6) {
            showError(input, "A senha deve ter pelo menos 6 caracteres.");
            return false;
        }

        if (input.tagName === "SELECT" && input.value === "") {
            showError(input, "Selecione uma opção.");
            return false;
        }

        showSuccess(input);
        return true;
    };

    // Aplicar validação em tempo real
    fields.forEach(input => {
        input.addEventListener("input", () => validateField(input));
        input.addEventListener("blur", () => validateField(input));
    });

    // Validação geral no submit
    form.addEventListener("submit", async (e) => {
        e.preventDefault();
        let valid = true;

        for (let input of fields) {
            const fieldValid = await validateField(input);
            if (!fieldValid) valid = false;
        }

        if (valid) {
            form.submit();
        }
    });
});

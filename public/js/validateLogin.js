document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("loginForm");
    const fields = form.querySelectorAll("input[required]");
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

            // 🔎 Verificar se o e-mail existe no sistema
            try {
                const response = await fetch(`/check_email?email=${encodeURIComponent(input.value)}`);
                if (response.ok) {
                    const data = await response.json();
                    if (!data.exists) {
                        showError(input, "Este e-mail não está cadastrado.");
                        return false;
                    }
                } else {
                    console.error("Erro na verificação de e-mail:", response.status);
                }
            } catch (err) {
                console.error("Erro ao verificar e-mail:", err);
            }
        }

        if (input.name === "password" && input.value.length < 6) {
            showError(input, "A senha deve ter pelo menos 6 caracteres.");
            return false;
        }

        showSuccess(input);
        return true;
    };

    // Eventos em tempo real
    fields.forEach(input => {
        input.addEventListener("input", () => validateField(input));
        input.addEventListener("blur", () => validateField(input));
    });

    // Validação final no envio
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

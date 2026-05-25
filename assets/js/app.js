document.addEventListener('DOMContentLoaded', () => {
    const cnpjInput = document.getElementById('cnpj');

    if (cnpjInput) {
        cnpjInput.addEventListener('input', function (e) {
            let value = e.target.value;
            value = value.replace(/\D/g, '');
            value = value.replace(/^(\d{2})(\d)/, '$1.$2');
            value = value.replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3');
            value = value.replace(/\.(\d{3})(\d)/, '.$1/$2');
            value = value.replace(/(\d{4})(\d)/, '$1-$2');
            e.target.value = value;
        });

        cnpjInput.addEventListener('blur', async function () {
            let cnpj = this.value.replace(/\D/g, '');
            if (cnpj.length != 14) return;

            try {
                let response = await fetch(`buscar_cnpj.php?cnpj=${cnpj}`);
                let data = await response.json();
                if (data.erro) return;

                if (document.getElementById('razao_social')) {
                    document.getElementById('razao_social').value = data.razao_social || '';
                }

                if (document.getElementById('nome_fantasia')) {
                    document.getElementById('nome_fantasia').value = data.nome_fantasia || '';
                }

                if (document.getElementById('cep')) {
                    document.getElementById('cep').value = data.cep || '';
                }

                if (document.getElementById('telefone')) {
                    document.getElementById('telefone').value = data.ddd_telefone_1 || '';
                }
            } catch (error) {
                console.log(error);
            }
        });
    }

    const cepInput = document.getElementById('cep');

    if (cepInput) {
        cepInput.addEventListener('input', function (e) {
            let value = e.target.value;
            value = value.replace(/\D/g, '');
            value = value.replace(/^(\d{5})(\d)/, '$1-$2');
            e.target.value = value;
        });

        cepInput.addEventListener('blur', async function () {
            let cep = this.value.replace(/\D/g, '');
            if (cep.length != 8) return;

            try {
                let response = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
                let data = await response.json();
                if (data.erro) return;

                if (document.getElementById('rua')) {
                    document.getElementById('rua').value = data.logradouro || '';
                }

                if (document.getElementById('bairro')) {
                    document.getElementById('bairro').value = data.bairro || '';
                }

                if (document.getElementById('cidade')) {
                    document.getElementById('cidade').value = data.localidade || '';
                }

                if (document.getElementById('uf')) {
                    document.getElementById('uf').value = data.uf || '';
                }
            } catch (error) {
                console.log(error);
            }
        });
    }

    const telefoneInput = document.getElementById('telefone');

    if (telefoneInput) {
        telefoneInput.addEventListener('input', function (e) {
            let value = e.target.value;
            value = value.replace(/\D/g, '');
            value = value.replace(/^(\d{2})(\d)/g, '($1) $2');
            value = value.replace(/(\d{4})(\d)/, '$1-$2');
            e.target.value = value;
        });
    }

    const celularInput = document.getElementById('celular');

    if (celularInput) {
        celularInput.addEventListener('input', function (e) {
            let value = e.target.value;
            value = value.replace(/\D/g, '');
            value = value.replace(/^(\d{2})(\d)/g, '($1) $2');
            value = value.replace(/(\d{5})(\d)/, '$1-$2');
            e.target.value = value;
        });
    }

    const modalSucesso = document.querySelector('.modal-sucesso');
    const modalErro = document.querySelector('.modal-erro');

    document.querySelectorAll('.modal-close').forEach(button => {
        button.addEventListener('click', () => {
            const modal = button.closest('.modal-sucesso, .modal-erro');

            if (modal) {
                modal.style.display = 'none';
            }
        });
    });

    setTimeout(() => {
        if (modalSucesso) {
            modalSucesso.style.display = 'none';
        }

        if (modalErro) {
            modalErro.style.display = 'none';
        }
    }, 2000);

    const userBtn = document.querySelector('.user-btn');

    if (userBtn) {
        userBtn.addEventListener('click', function (event) {
            event.stopPropagation();
            document.getElementById('userDropdown').classList.toggle('active');
        });
    }

    document.querySelectorAll('[data-href]').forEach(item => {
        item.addEventListener('click', () => {
            window.location.href = item.dataset.href;
        });
    });

    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', () => {
            const target = document.querySelector(link.getAttribute('href'));

            if (target) {
                setTimeout(() => target.focus({ preventScroll: true }), 400);
            }
        });
    });
});

window.addEventListener('click', function(e) {
    const menu = document.querySelector('.user-menu');
    const dropdown = document.getElementById('userDropdown');

    if (menu && dropdown && !menu.contains(e.target)) {
        dropdown.classList.remove('active');
    }
});

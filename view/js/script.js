
        // // Afficher/masquer le mot de passe
        // document.getElementById('togglePassword').addEventListener('click', function() {
        //     const passwordInput = document.getElementById('password');
        //     const icon = this.querySelector('i');
            
        //     if (passwordInput.type === 'password') {
        //         passwordInput.type = 'text';
        //         icon.classList.remove('fa-eye');
        //         icon.classList.add('fa-eye-slash');
        //     } else {
        //         passwordInput.type = 'password';
        //         icon.classList.remove('fa-eye-slash');
        //         icon.classList.add('fa-eye');
        //     }
        // });
        
        // // Simuler un terminal qui s'active
        // const terminalOutput = document.getElementById('terminalOutput');
        // const inputs = document.querySelectorAll('.input-field');
        
        // inputs.forEach(input => {
        //     input.addEventListener('focus', function() {
        //         terminalOutput.classList.add('active');
        //         terminalOutput.innerHTML = `
        //             <div>> SAISIE DÉTECTÉE DANS LE CHAMP: ${this.placeholder}</div>
        //             <div>> ANALYSE EN COURS...</div>
        //             <div>> VÉRIFICATION DES CRITÈRES DE SÉCURITÉ...</div>
        //             <div>> PRÊT POUR LA VALIDATION...</div>
        //         `;
        //     });
            
        //     input.addEventListener('blur', function() {
        //         if (this.value.trim() !== '') {
        //             terminalOutput.innerHTML = `
        //                 <div>> DONNÉES SAISIES: "${this.value}"</div>
        //                 <div>> FORMAT ACCEPTÉ</div>
        //                 <div>> EN ATTENTE DE LA SUITE...</div>
        //             `;
        //         }
        //     });
        // });
        
        // // Validation du formulaire
        // document.getElementById('accessForm').addEventListener('submit', function(event) {
        //     const nom = document.getElementById('nom').value.trim();
        //     const prenom = document.getElementById('prenom').value.trim();
        //     const password = document.getElementById('password').value;
            
        //     if (!nom || !prenom || !password) {
        //         event.preventDefault();
        //         terminalOutput.innerHTML = `
        //             <div>> ERREUR: CHAMPS MANQUANTS</div>
        //             <div>> TOUS LES CHAMPS DOIVENT ÊTRE REMPLIS</div>
        //             <div>> VEUILLEZ RÉESSAYER...</div>
        //         `;
        //         terminalOutput.style.color = '#ff5555';
                
        //         setTimeout(() => {
        //             terminalOutput.style.color = '#80ff80';
        //         }, 3000);
        //     } else {
        //         event.preventDefault(); // Pour montrer l'animation
                
        //         terminalOutput.innerHTML = `
        //             <div>> INITIATION DE LA VÉRIFICATION...</div>
        //             <div>> CRYPTAGE DES DONNÉES...</div>
        //             <div>> TRANSMISSION AU SERVEUR...</div>
        //             <div>> REDIRECTION EN COURS...</div>
        //         `;
                
        //         // Soumettre après un délai
        //         setTimeout(() => {
        //             this.submit();
        //         }, 2000);
        //     }
        // });
        
        // // Effet de frappe pour le terminal
        // function typeWriter(element, text, speed = 50) {
        //     let i = 0;
        //     element.innerHTML = '';
            
        //     function typing() {
        //         if (i < text.length) {
        //             element.innerHTML += text.charAt(i);
        //             i++;
        //             setTimeout(typing, speed);
        //         }
        //     }
            
        //     typing();
        // }
        
        // // Initialisation du terminal
        // window.addEventListener('load', function() {
        //     setTimeout(() => {
        //         terminalOutput.classList.add('active');
        //     }, 1000);
        // });

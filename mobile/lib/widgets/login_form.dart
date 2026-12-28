
import 'package:material_ui/material_ui.dart';
import 'package:mobile/services/auth_service.dart';
import 'package:mobile/theme/app_colors.dart';
import 'package:mobile/widgets/champ_text.dart';

class LoginForm extends StatefulWidget {
  final VoidCallback onCreerCompte;

  const LoginForm({
    super.key,
    required this.onCreerCompte,
  });

  @override
  State<LoginForm> createState() => _LoginFormState();
}

class _LoginFormState extends State<LoginForm> {

  final _email = TextEditingController();
  final _mdp = TextEditingController();

  bool _souvenir = false;
  String? _erreurEmail;
  String? _erreurMdp;
  bool _envoi = false;



  @override
    void dispose() {
      _email.dispose();
      _mdp.dispose();

      super.dispose();
    }

    Future<void> _connecter() async 
    {
      final email = _email.text.trim();
      setState(() {
        _erreurEmail = email.isEmpty ? 'Veuillez entrer votre e-mail' : (!email.contains('@') ? 'Veuillez entrer un e-mail valide' : null);
        _erreurMdp = _mdp.text.isEmpty ? 'Veuillez entrer votre mot de passe' : null;
      });
      if(_erreurEmail != null || _erreurMdp != null) return;
      {
        setState(() 
          => _envoi = true
        );
        final rep = await AuthService.envoyer('connexion',
        {
          'email' : email,
          'mot_de_passe' : _mdp.text,
        });
        if(!mounted) return;
        setState(() {
          _envoi = false;
          _erreurEmail = rep.erreurs['email'];
          _erreurMdp = rep.erreurs['mot_de_passe'];
        });
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(rep.succes ? 'Connexion reussie' : rep.message),
        ));
    }
    }
  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        ChampText(
          etiquette: 'E-mail :',
           indice: 'mecapilot@gmail.com',
           messageError: _erreurEmail,
           icone:  Icons.alternate_email,
           clavier: TextInputType.emailAddress,
            controller: _email,
          ),
          const SizedBox(height: 16,),
          ChampText(
            etiquette: 'Mot de passe :',
             indice: 'Minimum 8 caracteres',
             icone: Icons.lock_outline,
             motDePasse: true,
              messageError: _erreurMdp,
              controller: _mdp,
            ),
          const SizedBox(height: 12,),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Row(
                children: [
                  SizedBox(
                    width: 24,
                    height: 24,
                    child: Checkbox(
                      value: _souvenir,
                      activeColor: AppColors.bleu,
                       onChanged: (valeur) {
                        setState(() {
                          _souvenir = valeur ?? false;
                        });
                       },
                      ),
                  ),
                  const SizedBox(width: 8,),
                  const Text(
                    'Se souvenir de moi',
                    style: TextStyle(
                      fontSize: 13,
                      color: AppColors.textSecondaire,
                    ),
                  ),
                ],
              ),
              TextButton(
                onPressed: () {},
                style: TextButton.styleFrom(
                  padding: EdgeInsets.zero,
                  minimumSize: Size.zero,
                  tapTargetSize: MaterialTapTargetSize.shrinkWrap,
                ),
                child: const Text(
                  'Mot de passe oublié ?',
                  style: TextStyle(
                    fontSize: 13,
                    fontWeight: FontWeight.w600,
                    color: AppColors.bleu,
                  ),
                ),
             ),
            ],
          ),
          const SizedBox(height: 20,),
          SizedBox(
            width: double.infinity,
            child: ElevatedButton(
              onPressed: 
                _envoi ? null : _connecter,
              
              style: ElevatedButton.styleFrom(
                backgroundColor: AppColors.bleu,
                foregroundColor: Colors.white,
                elevation: 0,
                padding: const EdgeInsets.symmetric(vertical: 16),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
                textStyle: const TextStyle(
                  fontSize: 15,
                  fontWeight: FontWeight.bold,
                  
                ),
              ),
               child: const Text('Se connecter'),
              ),
              
          ),
          const SizedBox(height: 20,),
          Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Text(
                'Pas encore de compte ?',
                style: TextStyle(
                  fontSize: 13,
                  color: AppColors.textSecondaire,
                ),
              ),
              TextButton(
                onPressed: () {
                  widget.onCreerCompte();
                },
                style: TextButton.styleFrom(
                  padding: const EdgeInsets.only(left: 6),
                  minimumSize: Size.zero, 
                  tapTargetSize: MaterialTapTargetSize.shrinkWrap,
                ),
                child: const Text(
                  'Créer un compte', 
                  style: TextStyle(
                    fontSize: 13,
                    fontWeight: FontWeight.bold,
                    color: AppColors.bleu,
                  ),
                ),
              ),
            ],
          ),
      ],
    );
  }
}
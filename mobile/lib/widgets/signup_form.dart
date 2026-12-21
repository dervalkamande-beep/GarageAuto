import 'package:material_ui/material_ui.dart';
import 'package:mobile/theme/app_colors.dart';
import 'package:mobile/widgets/champ_text.dart';
import 'package:mobile/services/auth_service.dart';

class SignupForm extends StatefulWidget {
  final VoidCallback onSeConnecte;
  

  const SignupForm({
    super.key,
    required this.onSeConnecte,
  
  });

  @override
  State<SignupForm> createState() => _SignupFormState();
}

class _SignupFormState extends State<SignupForm> {

  final _nom = TextEditingController();
  final _prenom = TextEditingController();
  final _email = TextEditingController();
  final _tel = TextEditingController();
  final _adresse = TextEditingController();
  final _mdp = TextEditingController();
  final _confirmation = TextEditingController();

  bool _accepte = false;
  Map<String, String> _erreurs = {};
  bool _envoi = false;

  @override
  void dispose()
  {
    _nom.dispose();
    _prenom.dispose();
    _email.dispose();
    _tel.dispose();
    _adresse.dispose();
    _mdp.dispose();
    _confirmation.dispose();
    super.dispose();
  }
  Future<void> _inscrire() async
  {
    if(_nom.text.trim().isEmpty || _prenom.text.trim().isEmpty || _email.text.trim().isEmpty || _tel.text.trim().isEmpty || _adresse.text.trim().isEmpty || _mdp.text.isEmpty || _confirmation.text.isEmpty) 
    {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Veuillez remplir tous les champs!'),
        ),
      );
      return;
    }
    if(!_email.text.contains('@'))
    {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text(
            'Veuillez saisir une adresse e-mail valide.'
          ),
        ),
      );
      return;
    }
    if(_mdp.text.length < 8)
    {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text(
            'Le mot de passe doit contenir au moins 8 caracteres.'
          ),
        ),
      );
      return;
    }
    if(_mdp.text != _confirmation.text)
    {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text(
            'Les mots de passe ne correspondent pas.'
          ),
        ),
      );
      return;
    }
    if(!_accepte) 
    {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text(
            'Veuillez accepter les conditions et les politiques de confientialité.'
          ),
        ),
      );
      return;
    }
    setState(() 
    => _envoi = true);
    final rep = await AuthService.envoyer('inscription', {
      'nom' : _nom.text.trim(),
      'prenom' : _prenom.text.trim(),
      'email' : _email.text.trim(),
      'telephone' : '+237${_tel.text.replaceAll(' ', '')}',
      'adresse' : _adresse.text.trim(),
      'mot_de_passe' : _mdp.text,
    });
    if(!mounted) return;
    setState(() {
      _envoi = false;
      _erreurs = rep.erreurs;
    });
  ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(rep.succes ? 'Compte crée avec succes, veuillez vous connecter' : rep.message),
  ));
  if(rep.succes) widget.onSeConnecte();

  }

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        const Text('Créer un compte', 
        style: TextStyle(
          fontSize: 20,
          fontWeight: FontWeight.bold,
          color: AppColors.text,
        ),
      ),
      const SizedBox(height: 4,),
      const Text(
        'Renseigner vos informations pour activer votre espace mecapilot',
        style: TextStyle(
          fontSize: 13,
          color: AppColors.textSecondaire,
        ),
      ),
      const SizedBox(height: 20,),
      Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Expanded(
            child: ChampText(
              etiquette: 'Nom(s) :',
               indice: 'Ex : Huncho',
               messageError: _erreurs['nom'],
                controller: _nom,
              ),
            ),
            const SizedBox(width: 12,),
            Expanded(
              child: ChampText(
                etiquette: 'Prenom(s) :',
                 indice: 'Stephane',
                 messageError: _erreurs['prenom'],
                  controller: _prenom,
                ),
              ),
        ],
      ),
      const SizedBox(height: 16,),
      ChampText(
        etiquette: 'E-mail :',
         indice: 'Mecapilot@gmail.com',
         messageError: _erreurs['email'],
          controller: _email,
        ),
        const SizedBox(height: 16,),
        ChampText(
          etiquette: 'Telephone :',
           indice: '6 XX XX XX XX',
           messageError: _erreurs['telephone'],
           prefixe: '+237',
           clavier: TextInputType.phone,
            controller: _tel,
          ),
          const SizedBox(height: 16,),
          ChampText(
            etiquette: 'Adresse :',
             indice: 'Nkoumekeke, Ambam',
             messageError: _erreurs['adresse'],
             icone:  Icons.location_on_outlined,
              controller: _adresse,
            ),
            const SizedBox(height: 16,),
            ChampText(
              etiquette: 'Mot de passe : ',
               indice: 'Minimum 8 caracteres',
               messageError: _erreurs['mot_de_passe'],
               icone: Icons.lock_outlined,
               motDePasse: true,
                controller: _mdp,
              ),
              const SizedBox(height: 16,),
              ChampText(
                etiquette: 'Confirmer le mot de passe : ',
                 indice: 'Retaper votre mot de passe ',
                 icone: Icons.verified_user_outlined,
                 motDePasse: true,
                  controller: _confirmation,
                ),
                const SizedBox(height: 16,),
                Row(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    SizedBox(
                      width: 24,
                      height: 24,
                      child: Checkbox(
                        value: _accepte,
                        activeColor: AppColors.bleu,
                         onChanged: (valeur) {
                          setState(() {
                            _accepte = valeur ?? false;
                          });
                         },
                        ),
                    ),
                    const SizedBox(width: 8,),
                    Expanded(
                      child: Wrap(
                        crossAxisAlignment: WrapCrossAlignment.center,
                        children: [
                          const Text(
                            'j\'accepte les ',
                            style: TextStyle(
                              fontSize: 12,
                              color: AppColors.textSecondaire,
                            ),
                          ),
                        TextButton(
                          onPressed: () {},
                          style: TextButton.styleFrom(
                            padding: EdgeInsets.zero,
                            minimumSize: Size.zero, 
                            tapTargetSize: MaterialTapTargetSize.shrinkWrap,
                          ),
                          child: const Text(
                            ' Conditions d\'utilisation',
                            style: TextStyle(
                              fontSize: 12,
                              color: AppColors.bleu,
                              decoration: TextDecoration.underline,
                            ),
                          ),
                        ),
                        const Text(
                          ' et la',
                          style: TextStyle(
                            fontSize: 12,
                            color: AppColors.textSecondaire,
                          ),
                        ),
                        TextButton(
                          onPressed: () {},
                          style: TextButton.styleFrom(
                            padding: EdgeInsets.zero,
                            minimumSize: Size.zero,
                            tapTargetSize: MaterialTapTargetSize.shrinkWrap,
                          ), 
                          child: const Text(
                            ' Politique de confidentialité',
                            style: TextStyle(
                              fontSize: 12,
                              color: AppColors.bleu,
                              decoration: TextDecoration.underline,
                            ),
                          ),
                        ),
                        const Text(
                          ' de Mecapilot',
                          style: TextStyle(
                            fontSize: 12,
                            color: AppColors.textSecondaire,
                          ),
                        ),
                        ],

                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 24,),
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton(
                    onPressed: _accepte && !_envoi ? _inscrire : null,
                    style: ElevatedButton.styleFrom(
                      backgroundColor: AppColors.bleu,
                      foregroundColor: Colors.white,
                      elevation: 2,
                      padding: const EdgeInsets.symmetric(vertical: 16),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12), 
                      ),
                      textStyle: const TextStyle(
                        fontSize: 15,
                        fontWeight: FontWeight.bold,
                      ),
                    ), 
                    child: const Row(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        Text('S\'inscrire'),
                        SizedBox(width: 10,),
                        Icon(Icons.arrow_forward),
                      ],
                    ),
                  ),
                ),
                const SizedBox(height: 20,),
                Row(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    const Text(
                      'Deja un compte ?',
                      style: TextStyle(
                        fontSize: 13,
                        color: AppColors.textSecondaire,
                      ),
                    ),
                    TextButton(
                      onPressed: widget.onSeConnecte,
                      style: TextButton.styleFrom(
                        padding: const EdgeInsets.only(left: 6),
                        minimumSize: Size.zero,
                        tapTargetSize: MaterialTapTargetSize.shrinkWrap,
                      ),
                       child: const Text(
                        'Se connecter',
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
import 'package:material_ui/material_ui.dart';
import 'package:mobile/widgets/onglet_auth.dart';
import 'package:mobile/widgets/signup_form.dart';
import 'package:mobile/theme/app_colors.dart';
import 'package:mobile/widgets/login_form.dart';

class AuthPage extends StatefulWidget {
  final int ongletInitial;
  // 0 = connexion, 1 = inscription

  const AuthPage({
    super.key,
    this.ongletInitial = 0,
  });

  @override
  State<AuthPage> createState() => _AuthPageState();


}

class _AuthPageState extends State<AuthPage> {

  late int _onglet;

  @override
  void initState() {
    super.initState();
  _onglet = widget.ongletInitial;

  }
  


  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.fromLTRB(20, 20, 20, 40),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              Center(
                child: AnimatedContainer(
                  duration: const Duration(milliseconds: 300),
                  curve: Curves.easeInOut,
                  width: _onglet == 0 ? 160 : 110,
                  child: Image.asset('assets/images/mecapilot-logo-512.png',
                  fit:  BoxFit.contain,
                ),
              ),
              ),
              const SizedBox(height: 16,),
              AnimatedSize(
                duration: const Duration(milliseconds: 300),
                curve: Curves.easeInOut,
                child: _onglet == 0
                ? const Column(
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    Text(
                      'Portail Atelier & Gestion',
                      textAlign: TextAlign.center,
                      style: TextStyle(
                        fontSize: 20,
                        fontWeight: FontWeight.bold,
                        color: AppColors.text,
                      ),
                    ),
                    SizedBox(height: 20,),
                  ],
                )
                : const SizedBox(width: double.infinity,),
                ),
                // onglet connexion et inscription
                Row(
                  children: [
                    Expanded(
                      child: OngletAuth(
                        titre: 'Connexion',
                        actif: _onglet == 0,
                        ontap: () {
                          setState(() {
                            _onglet = 0;
                          });
                        },
                      ),
                    ),
                    Expanded(
                      child: OngletAuth(
                        titre: 'Inscription',
                        actif: _onglet == 1,
                        ontap: () {
                          setState(() {
                            _onglet = 1;
                          });
                        },
                      ),
                    ),
                  ],
                ),
                const Divider(height: 1, color: AppColors.bordure,),
                const SizedBox(height: 20,),

                // changement de formulaire
                AnimatedSize(
                  duration: const Duration(milliseconds: 300),
                  curve: Curves.easeInOut,
                  child: AnimatedSwitcher(
                    duration: const Duration(milliseconds: 250),
                    child: _onglet == 0
                    ? LoginForm(key: const ValueKey('login'),
                      onCreerCompte: () {
                        setState(() {
                          _onglet = 1;
                        });
                      },)
                    : SignupForm(key: const ValueKey('signup'),
                    onSeConnecte: () {
                      setState(() {
                        _onglet = 0;
                      });
                    },),
                  ),
                ),
            ],
          ),
        ),
      ),
    );
  }
}
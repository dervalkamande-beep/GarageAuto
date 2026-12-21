
import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:flutter/foundation.dart';





import 'package:mobile/services/api_config.dart';

class ReponseAuth{
  final bool succes;
  final String message;
  final Map<String, String> erreurs;
  final Map<String, dynamic> donnees;
  
  ReponseAuth({
    required this.succes,
    required this.message,
    required this.erreurs,
    required this.donnees,
  });

}

class AuthService {
  static Future<ReponseAuth> envoyer(
    String route, Map<String, String> corps
  ) async {
    try {
      final r = await http.post(
        Uri.parse('${ApiConfig.baseUrl}/api/auth/$route'),
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json'
        },
        body: jsonEncode(corps),
      )
        .timeout(const Duration(seconds: 15));
        
        if(r.statusCode == 401) {
          debugPrint('$route -> ${r.statusCode} ${r.body}');
          return ReponseAuth(
            succes: false,
            message: 'Identifiants invalides',
            erreurs: {},
            donnees: {},
          );
        }
        final json = jsonDecode(r.body) as Map<String, dynamic>;
        if(r.statusCode == 200 || r.statusCode == 201) {
          return ReponseAuth(
            succes: true,
            message: '',
            erreurs: {},
            donnees: json
          );
        }
        if (r.statusCode == 422) {
            final erreurs = <String, String>{};

            (json['errors'] as Map<String, dynamic>? ?? {})
                .forEach((champ, liste) {
              erreurs[champ] = (liste as List).first.toString();
            });

            return ReponseAuth(
              succes: false,
              message: 'Vérifiez les informations saisies',
              erreurs: erreurs,
              donnees: {},
            );
          }
        return ReponseAuth(
           succes:  false, 
          message:  'Erreur du serveur (${r.statusCode})',
          erreurs: {},
          donnees: {},
        
        );
      
    }
    catch(e) {
      return ReponseAuth(
        succes:  false,
        message:  'impoossible de se connecter au serveur',
        erreurs: {},
        donnees: {},
        
      );
    }
  }
}
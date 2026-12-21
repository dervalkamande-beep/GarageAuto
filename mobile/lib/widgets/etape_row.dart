import 'package:material_ui/material_ui.dart';
import 'package:mobile/theme/app_colors.dart';

class EtapeRow extends StatelessWidget {
 final String numero;
 final String texte;

 const EtapeRow({
  super.key,
  required this.numero,
  required this.texte,
 });

  @override
  Widget build(BuildContext context) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.center,
      children: [
         Container(
          width: 32,
          height: 32,
          alignment: Alignment.center,
          decoration:  BoxDecoration(
            color: AppColors.bleu,
            shape: BoxShape.circle,
          ),
          child: Text(numero,
          style:  const TextStyle(
            fontSize: 14,
            fontWeight: FontWeight.bold,
            color: Colors.white,
          ),
        ),
        ),
        const SizedBox(width: 14,),
        Expanded(
          child: Text(texte,
          style: const TextStyle(
            fontSize: 14,
            fontWeight: FontWeight.w500,
            color: AppColors.text,
          ),
        ),
        ),
      ],
      
    );
  }
}
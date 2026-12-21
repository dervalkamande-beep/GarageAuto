import 'package:material_ui/material_ui.dart';
import 'package:mobile/theme/app_colors.dart';

class OngletAuth extends StatelessWidget {
  final String titre;
  final bool actif;
  final VoidCallback ontap;

  const OngletAuth({
    super.key,
    required this.titre,
    required this.actif,
    required this.ontap,
  });


  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: ontap,
      child: Container(
        padding: const EdgeInsets.symmetric(vertical: 12),
        alignment: Alignment.center,
        decoration: BoxDecoration(
          border: Border(
            bottom: BorderSide(
              color: actif ? AppColors.bleu : Colors.transparent,
              width: 2,
            ),
          ),
        ),
        child: Text(
          titre, 
          style: TextStyle(
            fontSize: 14,
            fontWeight: FontWeight.bold,
            color: actif ? AppColors.bleu : AppColors.textClair,
          ),
        ),
      ),
    );
  }
}
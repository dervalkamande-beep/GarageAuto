import 'package:material_ui/material_ui.dart';
import 'package:mobile/theme/app_colors.dart';

class FeatureCard extends StatelessWidget {
  // l icone a afficher ( final : la valeur est donnee une fois et ne change plus)
  final IconData icone;
  // le titre de la carte
  final String titre;
  // la description de la carte
  final String description;

  const FeatureCard({
    super.key,
    //ranger la valeur de l icone recu dans le champ icone obligatoire
    required this.icone,
    required this.titre,
    required this.description,
  });


  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(
          color: AppColors.bordure
      ),
      boxShadow: const [
        BoxShadow(
          color: Color(0x0D123A8F),
          blurRadius: 12,
          offset: Offset(0, 2),
        )
      ],
    ),
     //placer l icone et le text cote a cote
    child: Row(
     // aligner les deux en haut
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Container(
          width: 44,
          height: 44,
          decoration: BoxDecoration(
            color: AppColors.bleuClair,
            borderRadius: BorderRadius.circular(12),
          ),
          child: Center(
            child: Icon(icone, size: 20, color:  AppColors.bleu),
          ),
        ),
      const SizedBox(width: 14),
      Expanded(
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(titre, 
              style: const TextStyle(
                fontSize: 14,
                fontWeight: FontWeight.bold,
                color: AppColors.text,
              ),
              ),
              const SizedBox(height: 2,),
              Text(description, 
                style: const TextStyle(
                  fontSize: 12,
                  height: 1.5,
                  color: AppColors.textSecondaire,
                ),)
          ],
        ) ,)
      ],
    ),
    );

  }
}
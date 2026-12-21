import 'package:material_ui/material_ui.dart';
import 'package:mobile/theme/app_colors.dart';


class ComparaisonRow extends StatelessWidget {
 final String avant;
 final String apres;

 const ComparaisonRow({
  super.key,
    required this.avant,
    required this.apres,
 });

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: EdgeInsetsGeometry.symmetric(vertical: 12),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.center,
        children: [
          Expanded(
            flex: 42,
            child: Text(avant,
            style: const TextStyle(
              fontSize: 12,
              color: AppColors.textClair,
              // text barré
              decoration: TextDecoration.lineThrough,
            ),
          ),
         ),
         const SizedBox(width: 8,),
         const Icon(Icons.arrow_forward, size: 16, color:  AppColors.bleu,),
         const SizedBox(width: 8,),
         Expanded(
          flex: 46,
          child: Text(apres, 
          textAlign: TextAlign.right,
          style: const TextStyle(
            fontSize: 12,
            fontWeight: FontWeight.w600,
            color: AppColors.bleu,
          ),
          ),
         )
        ],
      ),
    );
  }
}
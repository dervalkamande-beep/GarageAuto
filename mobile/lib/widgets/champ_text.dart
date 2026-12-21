import 'package:material_ui/material_ui.dart';
import 'package:mobile/theme/app_colors.dart';

class ChampText extends StatefulWidget {
  
  final String etiquette;
  final String indice;
  final IconData? icone;
  final bool motDePasse;
  final TextInputType? clavier;
  final TextEditingController controller;
   final String? prefixe; 
   final String? messageError;

  const ChampText({
    super.key,
    required this.etiquette,
    required this.indice,
    required this.controller,
    this.icone,
    this.prefixe,
    this.messageError,

    this.motDePasse = false,
    this.clavier,

  });
  @override





  State<ChampText> createState() => _ChampTextState();
}


class _ChampTextState extends State<ChampText> {
 

  bool _masque = true;
  
  @override
   Widget build(BuildContext context)
  {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          widget.etiquette,
          style: const TextStyle(
            fontSize: 13,
            fontWeight: FontWeight.w700,
            color: AppColors.text,
          ),
        ),
        const SizedBox(height: 6,),
        TextField(
          controller: widget.controller,
          keyboardType: widget.clavier,
          obscureText: widget.motDePasse && _masque,
          decoration: InputDecoration(
            hintText: widget.indice,
            errorText: widget.messageError,
            hintStyle: const TextStyle(
              fontSize: 14,
              color: AppColors.textClair,
            ),
            filled: true,
            fillColor: AppColors.fond,
            contentPadding: const EdgeInsets.symmetric(
              vertical: 14,
              horizontal: 14,
            ),
            prefixIcon: widget.prefixe != null
            ? Padding(
              padding: const EdgeInsets.only(left: 14, right: 10),
              child: Center(
                widthFactor: 1,
                child:  Text(
                  widget.prefixe!,
                  style: const TextStyle(
                    fontSize: 14,
                    fontWeight: FontWeight.bold,
                    color: AppColors.text,
                  ),
                ),
              ),
            )
              : (widget.icone != null
              ? Icon(widget.icone,  size: 20, color: AppColors.textClair): null),
            suffixIcon: widget.motDePasse
            ? IconButton(
              icon: Icon(
                _masque
                ? Icons.visibility_outlined
                : Icons.visibility_off_outlined,
                size: 20,
                color: AppColors.textClair,
              ),
               onPressed: () {
                setState(() {
                  _masque = !_masque;
                });
               },
               )
               : null,
               enabledBorder: OutlineInputBorder(
                borderRadius: BorderRadius.circular(12),
                borderSide: const BorderSide(color: AppColors.bordureChamp),

               ),
               focusedBorder: OutlineInputBorder(
                borderRadius: BorderRadius.circular(12),
                borderSide: const BorderSide(color: AppColors.bleu, width: 1.5),
               ),
          ),
        ),
      ],
    );
  }

  
}
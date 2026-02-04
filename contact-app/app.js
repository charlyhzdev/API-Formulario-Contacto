const express = require('express');
const { body, validationResult } = require('express-validator');

const app = express();
const port = process.env.PORT || 3000;

app.set('view engine', 'ejs');
app.set('views', __dirname + '/views');

app.use(express.urlencoded({ extended: true }));

const nameRegex = /^[A-Za-zÀ-ÿ\s]+$/;

app.get('/', (req, res) => {
  res.render('home');
});

app.get('/contacte', (req, res) => {
  res.render('contacte', { errors: {}, values: {} });
});

app.post(
  '/contacte',
  [
    body('nom')
      .trim()
      .notEmpty().withMessage('El camp Nom és obligatori')
      .matches(nameRegex).withMessage('El camp Nom només pot contenir lletres'),
    body('cognoms')
      .trim()
      .notEmpty().withMessage('El camp Cognoms és obligatori')
      .matches(nameRegex).withMessage('El camp Cognoms només pot contenir lletres'),
    body('telefon')
      .trim()
      .notEmpty().withMessage('El camp Telèfon és obligatori')
      .isNumeric().withMessage('El camp Telèfon només pot contenir números')
      .isLength({ min: 9, max: 9 }).withMessage('El camp Telèfon ha de tenir 9 dígits'),
    body('descripcio')
      .trim()
      .notEmpty().withMessage('La descripció és obligatòria')
      .isLength({ max: 250 }).withMessage('La descripció no pot superar 250 caràcters'),
  ],
  (req, res) => {
    console.log('[Contacte] Formulari rebut:', {
      nom: req.body.nom,
      cognoms: req.body.cognoms,
      telefon: req.body.telefon,
      descripcio: req.body.descripcio,
    });
    const errors = validationResult(req);
    const values = {
      nom: req.body.nom,
      cognoms: req.body.cognoms,
      telefon: req.body.telefon,
      descripcio: req.body.descripcio,
    };

    if (!errors.isEmpty()) {
      const mapped = errors.array().reduce((acc, err) => {
        acc[err.path] = err.msg;
        return acc;
      }, {});
      return res.status(422).render('contacte', { errors: mapped, values });
    }

    return res.render('success', { values });
  }
);

app.listen(port, () => {
  console.log(`Contact app running on http://localhost:${port}`);
});

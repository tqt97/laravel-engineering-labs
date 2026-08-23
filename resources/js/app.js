import { bootFailureLabs } from './runners/failure.js';
import { bootIntermediateLab } from './runners/intermediate.js';
import { bootPortalSearch } from './runners/portal.js';
import { bootFeatureExtension } from './core/feature-loader.js';
import { bootLayout } from './core/layout.js';

bootLayout();
bootFailureLabs();
bootIntermediateLab();
bootPortalSearch();
bootFeatureExtension();

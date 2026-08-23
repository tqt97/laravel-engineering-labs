import { bootFailureLabs } from './runners/failure.js';
import { bootIntermediateLab } from './runners/intermediate.js';
import { bootPortalSearch } from './runners/portal.js';
import { bootFeatureExtension } from './core/feature-loader.js';

bootFailureLabs();
bootIntermediateLab();
bootPortalSearch();
bootFeatureExtension();

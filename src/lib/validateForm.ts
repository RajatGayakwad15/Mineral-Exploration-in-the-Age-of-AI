export interface RegistrationInput {
  fullName: string;
  email: string;
  country: string;
  phone: string;
  organization: string;
  jobTitle: string;
}

export interface ValidationResult {
  valid: boolean;
  errors: Partial<Record<keyof RegistrationInput, string>>;
}

const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

export function validateRegistration(input: RegistrationInput): ValidationResult {
  const errors: ValidationResult["errors"] = {};
  const req = (v: string) => v.trim().length > 0;

  if (!req(input.fullName)) errors.fullName = "Please enter your full name.";
  if (!req(input.email)) errors.email = "Please enter your email.";
  else if (!EMAIL_RE.test(input.email.trim())) errors.email = "Enter a valid email address.";
  if (!req(input.country)) errors.country = "Select your country.";
  if (!req(input.phone)) errors.phone = "Enter your phone number.";
  else if (input.phone.replace(/\D/g, "").length < 6) errors.phone = "Enter a valid phone number.";
  if (!req(input.organization)) errors.organization = "Enter your organization.";
  if (!req(input.jobTitle)) errors.jobTitle = "Enter your job title.";

  return { valid: Object.keys(errors).length === 0, errors };
}

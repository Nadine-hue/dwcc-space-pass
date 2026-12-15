import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';
import ts from 'typescript';

const source = await readFile(new URL('../src/space-pass-model.ts', import.meta.url), 'utf8');
const { outputText } = ts.transpileModule(source, {
  compilerOptions: { target: ts.ScriptTarget.ES2020, module: ts.ModuleKind.ESNext },
});
const model = await import(`data:text/javascript;base64,${Buffer.from(outputText).toString('base64')}`);
const state = model.seedState();
const student = state.users.find(user => user.role === 'Student');
const adviser = state.users.find(user => user.role === 'Adviser');
const base = state.requests[0];
const request = (owner, classification, items = []) => ({
  ...base, facilityId: state.resources.find(resource => resource.kind === 'Facility' && resource.owner === owner).id,
  classification, items, approvals: {}, status: 'Pending Approval',
});
const names = record => model.workflow(record, state.resources).map(stage => stage.roles.join('|'));
assert.equal(model.roles.length, 11);
assert.equal(new Set(model.roles).size, 11);
for (const role of model.roles) {
  if (model.managers.includes(role)) {
    assert(!model.navFor(role).includes('Calendar'));
    assert(model.navFor(role).includes('Schedule'));
  } else {
    assert.equal(model.navFor(role).filter(label => label === 'Calendar').length, 1);
    assert.equal(model.navFor(role)[1], 'Calendar');
  }
}
assert.equal(model.departments.length, 8);
assert.equal(state.users.filter(user => user.role === 'Adviser').length, 8);
assert.equal(state.resources.find(resource => resource.name === 'Big Projector').owner, 'ISSO');
assert.equal(state.resources.find(resource => resource.name === 'Small Projector').owner, 'Properties Personnel');
assert.deepEqual(names(request('ISSO', 'Academic')), ['VPAA', 'Adviser|Dean', 'ISSO', 'VPA']);
assert.deepEqual(names(request('ISSO', 'Non-Academic')), ['Dean', 'ISSO', 'VPA']);
assert.deepEqual(names(request('COMLAB', 'Academic')), ['VPAA', 'Adviser', 'Dean', 'COMLAB', 'VPA']);
assert.deepEqual(names(request('COMLAB', 'Non-Academic')), ['Adviser', 'Dean', 'COMLAB', 'VPA']);
const items = ['Small Projector', 'Chairs'].map(name => ({
  resourceId: state.resources.find(resource => resource.name === name).id,
  quantity: 2, released: 0, returned: 0,
}));
for (const owner of ['ISSO', 'COMLAB']) for (const classification of ['Academic', 'Non-Academic']) {
  const stages = model.workflow(request(owner, classification, items), state.resources);
  const owners = stages.find(stage => stage.key === 'owners');
  assert(owners.parallel);
  assert.deepEqual(new Set(owners.roles), new Set(['Properties Personnel', 'GS Supervisor']));
  assert.equal(stages[stages.length - 1].roles[0], 'VPA');
}
const ownItem = { ...items[0], resourceId: state.resources.find(resource => resource.name === 'Microphone').id };
assert(!model.workflow(request('ISSO', 'Academic', [ownItem]), state.resources).some(stage => stage.key === 'owners'));
const standalone = { ...request('ISSO', 'Academic', items), type: 'Equipment', facilityId: '' };
assert.deepEqual(names(standalone), ['Properties Personnel|GS Supervisor']);
assert(!model.canApprove(state.users.find(user => user.role === 'VPA'), standalone, state.resources));
assert(!model.canApprove(state.users.find(user => user.role === 'VPAA'), standalone, state.resources));
assert(!model.canApprove(state.users.find(user => user.role === 'System Administrator'), base, state.resources));
assert(!model.canSee(student, { ...base, requesterId: 'other-student' }, state.resources));
assert(!model.canSee(adviser, { ...base, department: 'Education' }, state.resources));
assert(!model.canSee(state.users.find(user => user.role === 'Dean'), standalone, state.resources));
assert(model.canEdit(student, { ...base, approvals: {}, status: 'Draft' }));
assert(!model.canEdit(student, { ...base, approvals: { test: {} }, status: 'Pending Approval' }));
assert(!model.canEdit(student, { ...base, status: 'Appeal Pending' }));
assert(model.canEdit(student, { ...base, approvals: { test: {} }, status: 'Returned for Revision' }));
const stage = model.workflow(base, state.resources)[0];
const approved = { ...base, approvals: { [model.approvalKey(stage, 'VPAA')]: { role: 'VPAA' } } };
assert(model.stageComplete(approved, stage));
assert.equal(model.currentStage(approved, state.resources).key, 'department');
const either = model.currentStage(approved, state.resources);
approved.approvals[model.approvalKey(either, 'Dean')] = { role: 'Dean' };
assert(model.stageComplete(approved, either));
const occupied = { ...base, status: 'Pending Approval' };
assert(model.conflict({ ...base, id: 'new' }, [occupied]));
assert(!model.conflict({ ...base, id: 'new' }, [{ ...occupied, status: 'Draft' }]));
assert(!model.conflict({ ...base, id: 'new' }, [{ ...occupied, status: 'Appeal Pending' }]));
const resource = { ...state.resources.find(item => item.name === 'Small Projector'), total: 10, unavailable: 1 };
const equipment = { ...standalone, items: [{ resourceId: resource.id, quantity: 4, released: 3, returned: 1, lost: 1 }], status: 'Approved' };
assert.deepEqual(model.stock(resource, [equipment]), { borrowed: 1, reserved: 1, available: 7 });
assert.deepEqual(model.stock(resource, [{ ...equipment, status: 'Revoked' }]), { borrowed: 1, reserved: 0, available: 8 });
assert.match(model.localNow(), /^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/);
const draftProgress = model.approvalProgress({ ...base, status: 'Draft' }, state.resources, state.users);
assert.equal(draftProgress.percent, 0);
assert(draftProgress.personnel.includes(student.name));
assert.equal(draftProgress.activeKey, undefined);
const pendingProgress = model.approvalProgress({ ...base, status: 'Pending Approval', approvals: {} }, state.resources, state.users);
assert.equal(pendingProgress.activeKey, 'vpaa');
assert(pendingProgress.personnel.includes('VPAA'));
const eitherProgress = model.approvalProgress({ ...approved, approvals: { [model.approvalKey(stage, 'VPAA')]: { role: 'VPAA' } } }, state.resources, state.users);
assert(eitherProgress.personnel.includes(' OR '));
assert(eitherProgress.personnel.includes(adviser.name));
const ownerProgress = model.approvalProgress(standalone, state.resources, state.users);
assert(ownerProgress.independent);
assert(ownerProgress.personnel.includes('Properties Personnel'));
assert(ownerProgress.personnel.includes('GS Supervisor'));
const appealProgress = model.approvalProgress({ ...base, status: 'Appeal Pending', rejectingRole: 'VPAA' }, state.resources, state.users);
assert.equal(appealProgress.activeKey, undefined);
assert(appealProgress.stageLabel.includes('editing remains locked'));
const rejectedProgress = model.approvalProgress({ ...base, status: 'Rejected', rejectingRole: 'VPAA' }, state.resources, state.users);
assert(rejectedProgress.stageLabel.includes('approval stopped'));
assert(rejectedProgress.personnel.includes('VPAA'));
const emptyEquipment = { ...standalone, status: 'Draft', items: [], approvals: {} };
assert.equal(model.approvalProgress(emptyEquipment, state.resources, state.users).percent, 0);
console.log('Space Pass model checks passed: role/department ownership, 9 approval routes, parallel/either stages, access scopes, edit locks, schedule conflicts and physical-stock accountability.');
